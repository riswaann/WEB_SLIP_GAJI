<?php

namespace App\Controllers;

class Defaults extends BaseController
{
    public function index()
    {
        $rows = $this->db->table('default_komponen_karyawan d')
            ->select('d.*, k.nik, k.nama AS nama_karyawan, c.kode_komponen, c.nama_komponen, c.jenis')
            ->join('karyawan k', 'k.id_karyawan=d.id_karyawan')
            ->join('komponen_gaji c', 'c.id_komponen=d.id_komponen')
            ->orderBy('k.nama')->orderBy('c.urutan_tampil')->orderBy('d.berlaku_mulai', 'DESC')->get()->getResultArray();

        $employees = $this->db->table('karyawan k')
            ->select('k.id_karyawan, k.nik, k.nama, t.kode_toko, t.nama_toko, j.nama_jabatan')
            ->join('toko t', 't.id_toko=k.id_toko', 'left')
            ->join('jabatan j', 'j.id_jabatan=k.id_jabatan', 'left')
            ->where('k.status_aktif', 1)->orderBy('k.nama')->get()->getResultArray();
        $components = $this->db->table('komponen_gaji')->where('status_aktif', 1)->orderBy('urutan_tampil')->get()->getResultArray();

        $effectiveDate = (string) ($this->request->getGet('tanggal') ?: date('Y-m-01'));
        $parsedDate = \DateTime::createFromFormat('!Y-m-d', $effectiveDate);
        if (! $parsedDate || $parsedDate->format('Y-m-d') !== $effectiveDate) $effectiveDate = date('Y-m-01');
        $defaults = $this->db->table('default_komponen_karyawan')
            ->where('berlaku_mulai <=', $effectiveDate)
            ->groupStart()->where('berlaku_sampai IS NULL', null, false)->orWhere('berlaku_sampai >=', $effectiveDate)->groupEnd()
            ->get()->getResultArray();
        $matrix = [];
        foreach ($defaults as $item) $matrix[(int) $item['id_karyawan']][(int) $item['id_komponen']] = $item;

        $editId = (int) ($this->request->getGet('edit') ?? 0);
        $editing = $editId ? $this->db->table('default_komponen_karyawan')->where('id_default', $editId)->get()->getRowArray() : null;
        return view('defaults/index', compact('rows', 'employees', 'components', 'editing', 'effectiveDate', 'matrix'));
    }

    /**
     * Simpan matriks default untuk banyak karyawan dan komponen sekaligus.
     * Nilai kosong diabaikan; nilai 0 dianggap nilai yang disengaja.
     * Jika mulai berlaku di tengah masa default lama, nilai lama ditutup sehari sebelumnya.
     */
    public function saveBulk()
    {
        $date = (string) $this->request->getPost('berlaku_mulai');
        $parsedDate = \DateTime::createFromFormat('!Y-m-d', $date);
        if (! $parsedDate || $parsedDate->format('Y-m-d') !== $date) {
            return redirect()->to(site_url('default-gaji'))->with('error', 'Tanggal mulai berlaku tidak valid.');
        }
        $values = $this->request->getPost('nominal') ?? [];
        if (! is_array($values) || ! $values) return redirect()->to(site_url('default-gaji'))->with('warning', 'Tidak ada nominal yang dikirim.');

        $saved = 0; $ignored = 0; $invalid = 0;
        $this->db->transBegin();
        try {
            foreach ($values as $employeeId => $componentValues) {
                $employeeId = (int) $employeeId;
                if (! is_array($componentValues) || ! $this->db->table('karyawan')->where('id_karyawan', $employeeId)->where('status_aktif', 1)->countAllResults()) { $ignored++; continue; }
                foreach ($componentValues as $componentId => $raw) {
                    if ($raw === '' || $raw === null) continue;
                    $componentId = (int) $componentId;
                    if (! is_numeric($raw) || (float) $raw < 0 || ! $this->db->table('komponen_gaji')->where('id_komponen', $componentId)->where('status_aktif', 1)->countAllResults()) { $invalid++; continue; }

                    $active = $this->db->table('default_komponen_karyawan')
                        ->where('id_karyawan', $employeeId)->where('id_komponen', $componentId)
                        ->where('berlaku_mulai <=', $date)
                        ->groupStart()->where('berlaku_sampai IS NULL', null, false)->orWhere('berlaku_sampai >=', $date)->groupEnd()
                        ->orderBy('berlaku_mulai', 'DESC')->get()->getRowArray();

                    if ($active && $active['berlaku_mulai'] === $date) {
                        $this->db->table('default_komponen_karyawan')->where('id_default', $active['id_default'])->update(['nominal_default' => (float) $raw, 'dibuat_oleh' => $this->currentAdminId()]);
                    } else {
                        if ($active) {
                            $previousDay = date('Y-m-d', strtotime($date . ' -1 day'));
                            $this->db->table('default_komponen_karyawan')->where('id_default', $active['id_default'])->update(['berlaku_sampai' => $previousDay]);
                        }
                        $next = $this->db->table('default_komponen_karyawan')
                            ->where('id_karyawan', $employeeId)->where('id_komponen', $componentId)
                            ->where('berlaku_mulai >', $date)->orderBy('berlaku_mulai', 'ASC')->get()->getRowArray();
                        $endDate = $next ? date('Y-m-d', strtotime($next['berlaku_mulai'] . ' -1 day')) : null;
                        if ($endDate && $endDate < $date) throw new \RuntimeException('Rentang tanggal default tidak valid.');
                        $this->db->table('default_komponen_karyawan')->insert([
                            'id_karyawan' => $employeeId, 'id_komponen' => $componentId,
                            'nominal_default' => (float) $raw, 'berlaku_mulai' => $date,
                            'berlaku_sampai' => $endDate, 'dibuat_oleh' => $this->currentAdminId(),
                        ]);
                    }
                    $saved++;
                }
            }
            if ($invalid > 0) throw new \RuntimeException('Ada ' . $invalid . ' nilai tidak valid. Tidak ada perubahan yang disimpan.');
            if ($this->db->transStatus() === false) throw new \RuntimeException('Transaksi database gagal.');
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Simpan default massal gagal: {error}', ['error' => $e->getMessage()]);
            return redirect()->to(site_url('default-gaji'))->with('error', 'Perubahan tidak disimpan. Periksa nominal dan rentang tanggal default.');
        }
        return redirect()->to(site_url('default-gaji?tanggal=' . $date))->with('success', "Berhasil menyimpan {$saved} nilai default. {$ignored} baris dilewati.");
    }

    public function save()
    {
        $rules = [
            'id_karyawan' => 'required|is_natural_no_zero',
            'id_komponen' => 'required|is_natural_no_zero',
            'nominal_default' => 'required|decimal',
            'berlaku_mulai' => 'required|valid_date[Y-m-d]',
            'berlaku_sampai' => 'permit_empty|valid_date[Y-m-d]',
        ];
        if (! $this->validate($rules)) return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        $employeeId = (int) $this->request->getPost('id_karyawan');
        $componentId = (int) $this->request->getPost('id_komponen');
        $start = (string) $this->request->getPost('berlaku_mulai');
        $end = $this->request->getPost('berlaku_sampai') ?: null;
        if ($end && $end < $start) return redirect()->back()->withInput()->with('error', 'Tanggal akhir tidak boleh sebelum tanggal mulai.');
        $editId = (int) $this->request->getPost('id_default');
        $query = $this->db->table('default_komponen_karyawan')->where('id_karyawan', $employeeId)->where('id_komponen', $componentId)
            ->where('berlaku_mulai <=', $end ?? '9999-12-31');
        if ($editId) $query->where('id_default !=', $editId);
        $query->groupStart()->where('berlaku_sampai IS NULL', null, false)->orWhere('berlaku_sampai >=', $start)->groupEnd();
        if ($query->countAllResults() > 0) return redirect()->back()->withInput()->with('error', 'Masa berlaku nilai default bertumpang tindih. Akhiri nilai lama terlebih dahulu.');
        try {
            $data = ['id_karyawan' => $employeeId, 'id_komponen' => $componentId, 'nominal_default' => $this->request->getPost('nominal_default'), 'berlaku_mulai' => $start, 'berlaku_sampai' => $end];
            if ($editId) {
                $this->db->table('default_komponen_karyawan')->where('id_default', $editId)->update($data);
                $message = 'Nilai default gaji berhasil diperbarui.';
            } else {
                $data['dibuat_oleh'] = $this->currentAdminId();
                $this->db->table('default_komponen_karyawan')->insert($data);
                $message = 'Nilai default gaji berhasil disimpan.';
            }
            return redirect()->to(site_url('default-gaji'))->with('success', $message);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal menyimpan default komponen: {error}', ['error' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Nilai default gagal disimpan. Periksa data karyawan dan komponen.');
        }
    }

    public function delete(int $id)
    {
        try {
            $this->db->table('default_komponen_karyawan')->where('id_default', $id)->delete();
            return redirect()->to(site_url('default-gaji'))->with('success', 'Nilai default berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to(site_url('default-gaji'))->with('error', 'Nilai default tidak dapat dihapus.');
        }
    }
}
