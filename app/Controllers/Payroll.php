<?php

namespace App\Controllers;

class Payroll extends BaseController
{
    public function index()
    {
        $periods = $this->db->table('periode_gaji')->orderBy('tahun', 'DESC')->orderBy('bulan', 'DESC')->get()->getResultArray();
        $periodId = (int) ($this->request->getGet('periode') ?? ($periods[0]['id_periode'] ?? 0));
        $selected = null;
        foreach ($periods as $period) if ((int) $period['id_periode'] === $periodId) $selected = $period;
        $rows = $periodId ? $this->slipsQuery()->where('s.id_periode', $periodId)->orderBy('s.nama_snapshot')->get()->getResultArray() : [];
        $employees = $this->db->table('karyawan')->where('status_aktif', 1)->orderBy('nama')->get()->getResultArray();
        return view('payroll/index', compact('periods', 'periodId', 'selected', 'rows', 'employees'));
    }

    public function generate()
    {
        $periodId = (int) $this->request->getPost('id_periode');
        $mode = (string) $this->request->getPost('mode');
        $period = $this->db->table('periode_gaji')->where('id_periode', $periodId)->get()->getRowArray();
        if (! $period || $period['status_periode'] !== 'TERBUKA') return redirect()->to(site_url('penggajian'))->with('error', 'Pilih periode yang terbuka.');
        if (! in_array($mode, ['massal', 'individual'], true)) return redirect()->to(site_url('penggajian'))->with('error', 'Mode penggajian tidak valid.');
        $query = $this->db->table('karyawan')->where('status_aktif', 1);
        if ($mode === 'individual') $query->where('id_karyawan', (int) $this->request->getPost('id_karyawan'));
        $employees = $query->get()->getResultArray();
        if (! $employees) return redirect()->to(site_url('penggajian?periode=' . $periodId))->with('error', 'Tidak ada karyawan aktif yang dapat diproses.');
        $created = 0; $skipped = 0; $errors = 0;
        foreach ($employees as $employee) {
            if ($this->db->table('slip_gaji')->where('id_karyawan', $employee['id_karyawan'])->where('id_periode', $periodId)->countAllResults()) { $skipped++; continue; }
            try {
                $this->createDraft($employee, $period);
                $created++;
            } catch (\Throwable $e) {
                $errors++;
                log_message('error', 'Gagal membuat draft untuk karyawan {id}: {error}', ['id' => $employee['id_karyawan'], 'error' => $e->getMessage()]);
            }
        }
        $msg = "Penggajian selesai. Draft dibuat: {$created}; sudah ada/dilewati: {$skipped}; gagal: {$errors}.";
        return redirect()->to(site_url('penggajian?periode=' . $periodId))->with($errors ? 'warning' : 'success', $msg);
    }

    private function createDraft(array $employee, array $period): void
    {
        $start = sprintf('%04d-%02d-01', $period['tahun'], $period['bulan']);
        $location = $this->db->table('toko t')->select('t.*, l.kode_lokasi, l.nama_lokasi, ko.nama_koordinator')
            ->join('lokasi l', 'l.id_lokasi=t.id_lokasi', 'left')->join('koordinator ko', 'ko.id_koordinator=t.id_koordinator', 'left')
            ->where('t.id_toko', $employee['id_toko'])->get()->getRowArray();
        $job = $this->db->table('jabatan')->where('id_jabatan', $employee['id_jabatan'])->get()->getRowArray();
        if (! $location || ! $job) throw new \RuntimeException('Data penempatan atau jabatan belum lengkap.');

        $number = 'SG-' . $period['tahun'] . sprintf('%02d', $period['bulan']) . '-' . preg_replace('/[^A-Za-z0-9]/', '', $employee['nik']);
        $this->db->transBegin();
        try {
            $this->db->table('slip_gaji')->insert([
                'nomor_slip' => $number, 'id_karyawan' => $employee['id_karyawan'], 'id_periode' => $period['id_periode'], 'id_pengguna' => $this->currentAdminId(),
                'nik_snapshot' => $employee['nik'], 'nama_snapshot' => $employee['nama'], 'status_ptkp_snapshot' => $employee['status_ptkp'],
                'bagian_snapshot' => $employee['bagian'], 'jabatan_snapshot' => $job['nama_jabatan'],
                'kode_toko_snapshot' => $location['kode_toko'], 'nama_toko_snapshot' => $location['nama_toko'],
                'kode_lokasi_snapshot' => $location['kode_lokasi'], 'nama_lokasi_snapshot' => $location['nama_lokasi'],
                'nama_koordinator_snapshot' => $location['nama_koordinator'], 'no_npwp_snapshot' => $employee['no_npwp'],
                'status_slip' => 'DRAFT',
            ]);
            $slipId = (int) $this->db->insertID();
            $defaults = $this->db->table('default_komponen_karyawan d')->select('d.*, c.nama_komponen, c.jenis')
                ->join('komponen_gaji c', 'c.id_komponen=d.id_komponen')->where('d.id_karyawan', $employee['id_karyawan'])
                ->where('c.status_aktif', 1)->where('d.berlaku_mulai <=', $start)
                ->groupStart()->where('d.berlaku_sampai IS NULL', null, false)->orWhere('d.berlaku_sampai >=', $start)->groupEnd()->get()->getResultArray();
            $included = [];
            foreach ($defaults as $default) {
                $this->db->table('detail_slip_gaji')->insert([
                    'id_slip' => $slipId, 'id_komponen' => $default['id_komponen'], 'nama_snapshot' => $default['nama_komponen'],
                    'jenis_snapshot' => $default['jenis'], 'nominal' => $default['nominal_default'], 'sumber_nilai' => 'DEFAULT',
                ]);
                $included[] = (int) $default['id_komponen'];
            }
            // Tunjangan jabatan pada master menjadi fallback bila tidak ada nilai khusus karyawan.
            if ($job['tunjangan_jabatan_default'] !== null) {
                $allowance = $this->db->table('komponen_gaji')->where('kode_komponen', 'TUNJANGAN_JABATAN')->where('status_aktif', 1)->get()->getRowArray();
                if ($allowance && ! in_array((int) $allowance['id_komponen'], $included, true)) {
                    $this->db->table('detail_slip_gaji')->insert([
                        'id_slip' => $slipId, 'id_komponen' => $allowance['id_komponen'], 'nama_snapshot' => $allowance['nama_komponen'],
                        'jenis_snapshot' => 'PENDAPATAN', 'nominal' => $job['tunjangan_jabatan_default'], 'sumber_nilai' => 'DEFAULT',
                    ]);
                }
            }
            $this->audit($slipId, 'DIBUAT', null, 'DRAFT', 'Draft dibuat melalui proses ' . ($this->request->getPost('mode') === 'massal' ? 'massal' : 'individual'));
            if ($this->db->transStatus() === false) throw new \RuntimeException('Transaksi pembuatan slip gagal.');
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    public function edit(int $id)
    {
        $slip = $this->getSlip($id);
        if (! $slip) return redirect()->to(site_url('penggajian'))->with('error', 'Slip tidak ditemukan.');
        $details = $this->db->table('detail_slip_gaji')->where('id_slip', $id)->orderBy('id_detail')->get()->getResultArray();
        $transactions = $this->db->table('detail_transaksi_lain')->where('id_slip', $id)->orderBy('id_detail_transaksi')->get()->getResultArray();
        $components = $this->db->table('komponen_gaji')->where('status_aktif', 1)->orderBy('urutan_tampil')->get()->getResultArray();
        $history = $this->db->table('riwayat_perubahan_slip r')->select('r.*, u.nama')
            ->join('pengguna u', 'u.id_pengguna=r.id_pengguna')->where('r.id_slip', $id)
            ->orderBy('r.dibuat_pada', 'DESC')->get()->getResultArray();
        return view('payroll/edit', compact('slip', 'details', 'transactions', 'components', 'history'));
    }

    public function save(int $id)
    {
        $slip = $this->getSlip($id);
        if (! $slip || $slip['status_slip'] !== 'DRAFT') return redirect()->to(site_url('penggajian'))->with('error', 'Hanya slip Draft yang dapat diedit.');
        $period = $this->db->table('periode_gaji')->where('id_periode', $slip['id_periode'])->get()->getRowArray();
        if (! $period || $period['status_periode'] !== 'TERBUKA') return redirect()->to(site_url('penggajian'))->with('error', 'Periode sudah ditutup.');

        $saldoNsbInput = $this->request->getPost('saldo_nsb');
        if ($saldoNsbInput !== null && $saldoNsbInput !== '' && (! is_numeric($saldoNsbInput) || (float) $saldoNsbInput < 0)) {
            return redirect()->back()->withInput()->with('error', 'Saldo NSB harus berupa angka nol atau lebih.');
        }
        $componentIds = $this->request->getPost('id_komponen') ?? [];
        $amounts = $this->request->getPost('nominal') ?? [];
        $sources = $this->request->getPost('sumber_nilai') ?? [];
        $transDesc = $this->request->getPost('deskripsi') ?? [];
        $transTypes = $this->request->getPost('jenis_transaksi') ?? [];
        $transAmounts = $this->request->getPost('nominal_transaksi') ?? [];
        if (! is_array($componentIds) || ! is_array($amounts) || ! is_array($sources) || ! is_array($transDesc) || ! is_array($transTypes) || ! is_array($transAmounts)) {
            return redirect()->back()->withInput()->with('error', 'Format rincian slip tidak valid. Muat ulang halaman lalu coba lagi.');
        }
        $seen = [];
        $details = [];
        foreach ($componentIds as $i => $componentId) {
            if (! $componentId) continue;
            $componentId = (int) $componentId;
            if (isset($seen[$componentId])) return redirect()->back()->withInput()->with('error', 'Komponen yang sama tidak boleh dimasukkan dua kali.');
            $seen[$componentId] = true;
            $component = $this->db->table('komponen_gaji')->where('id_komponen', $componentId)->where('status_aktif', 1)->get()->getRowArray();
            if (! $component) return redirect()->back()->withInput()->with('error', 'Komponen gaji tidak valid.');
            $amount = $amounts[$i] ?? '0';
            if (! is_numeric($amount) || (float) $amount < 0) return redirect()->back()->withInput()->with('error', 'Nominal komponen harus angka nol atau lebih.');
            $details[] = ['id_slip' => $id, 'id_komponen' => $componentId, 'nama_snapshot' => $component['nama_komponen'], 'jenis_snapshot' => $component['jenis'], 'nominal' => (float) $amount, 'sumber_nilai' => (($sources[$i] ?? 'MANUAL') === 'DEFAULT' ? 'DEFAULT' : 'MANUAL')];
        }
        $transactions = [];
        foreach ($transDesc as $i => $description) {
            $description = trim((string) $description);
            $amount = $transAmounts[$i] ?? '0';
            if ($description === '' && (float) $amount === 0.0) continue;
            if ($description === '' || ! is_numeric($amount) || (float) $amount < 0 || ! in_array($transTypes[$i] ?? '', ['PENDAPATAN', 'POTONGAN'], true)) return redirect()->back()->withInput()->with('error', 'Periksa deskripsi, jenis, dan nominal transaksi tambahan.');
            $transactions[] = ['id_slip' => $id, 'deskripsi' => $description, 'jenis_transaksi' => $transTypes[$i], 'nominal' => (float) $amount];
        }

        $this->db->transBegin();
        try {
            $this->db->table('detail_slip_gaji')->where('id_slip', $id)->delete();
            $this->db->table('detail_transaksi_lain')->where('id_slip', $id)->delete();
            if ($details) $this->db->table('detail_slip_gaji')->insertBatch($details);
            if ($transactions) $this->db->table('detail_transaksi_lain')->insertBatch($transactions);
            $this->db->table('slip_gaji')->where('id_slip', $id)->update([
                'saldo_nsb' => ($saldoNsbInput === '' || $saldoNsbInput === null ? null : (float) $saldoNsbInput),
                'catatan' => $this->request->getPost('catatan'),
            ]);
            $this->recalculate($id);
            $this->audit($id, 'DIUBAH', 'DRAFT', 'DRAFT', 'Rincian slip diperbarui.');
            if ($this->db->transStatus() === false) throw new \RuntimeException('Transaksi penyimpanan slip gagal.');
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Gagal menyimpan slip {id}: {error}', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Perubahan slip gagal disimpan. Data sebelumnya tetap dipertahankan.');
        }
        return redirect()->to(site_url('penggajian/slip/' . $id))->with('success', 'Slip gaji berhasil disimpan sebagai Draft.');
    }

    private function recalculate(int $id): void
    {
        $income = (float) ($this->db->table('detail_slip_gaji')->selectSum('nominal')->where('id_slip', $id)->where('jenis_snapshot', 'PENDAPATAN')->get()->getRowArray()['nominal'] ?? 0);
        $deduction = (float) ($this->db->table('detail_slip_gaji')->selectSum('nominal')->where('id_slip', $id)->where('jenis_snapshot', 'POTONGAN')->get()->getRowArray()['nominal'] ?? 0);
        $income += (float) ($this->db->table('detail_transaksi_lain')->selectSum('nominal')->where('id_slip', $id)->where('jenis_transaksi', 'PENDAPATAN')->get()->getRowArray()['nominal'] ?? 0);
        $deduction += (float) ($this->db->table('detail_transaksi_lain')->selectSum('nominal')->where('id_slip', $id)->where('jenis_transaksi', 'POTONGAN')->get()->getRowArray()['nominal'] ?? 0);
        $this->db->table('slip_gaji')->where('id_slip', $id)->update(['gaji_bruto' => $income, 'total_potongan' => $deduction, 'gaji_diterima' => $income - $deduction]);
    }

    public function finalize(int $id)
    {
        $slip = $this->getSlip($id);
        if (! $slip || $slip['status_slip'] !== 'DRAFT') return redirect()->to(site_url('penggajian'))->with('error', 'Slip tidak dapat difinalisasi.');
        $period = $this->db->table('periode_gaji')->where('id_periode', $slip['id_periode'])->get()->getRowArray();
        if (! $period || $period['status_periode'] !== 'TERBUKA') return redirect()->to(site_url('penggajian'))->with('error', 'Periode tidak terbuka.');

        $livePlacement = $this->db->table('karyawan k')
            ->select('k.nik,k.nama,k.status_ptkp,k.bagian,k.no_npwp,j.nama_jabatan,t.kode_toko,t.nama_toko,l.kode_lokasi,l.nama_lokasi,ko.nama_koordinator')
            ->join('jabatan j', 'j.id_jabatan=k.id_jabatan')
            ->join('toko t', 't.id_toko=k.id_toko')
            ->join('lokasi l', 'l.id_lokasi=t.id_lokasi', 'left')
            ->join('koordinator ko', 'ko.id_koordinator=t.id_koordinator', 'left')
            ->where('k.id_karyawan', $slip['id_karyawan'])->get()->getRowArray();
        if (! $livePlacement || ! $livePlacement['nama_lokasi'] || ! $livePlacement['kode_lokasi']) {
            return redirect()->to(site_url('penggajian/slip/' . $id))->with('error', 'Slip belum dapat difinalisasi: toko karyawan belum dipetakan ke lokasi. Lengkapi master Toko terlebih dahulu.');
        }

        $required = $this->db->table('komponen_gaji')->where('status_aktif', 1)->where('wajib_diisi', 1)->get()->getResultArray();
        foreach ($required as $component) {
            $line = $this->db->table('detail_slip_gaji')->where('id_slip', $id)->where('id_komponen', $component['id_komponen'])->get()->getRowArray();
            if (! $line || (float) $line['nominal'] <= 0) {
                return redirect()->to(site_url('penggajian/slip/' . $id))->with('error', 'Komponen wajib "' . $component['nama_komponen'] . '" harus diisi dengan nominal lebih dari nol sebelum finalisasi.');
            }
        }

        $this->db->transBegin();
        try {
            // Ambil ulang status agar permintaan lama tidak menimpa perubahan yang sudah terjadi.
            $activePeriod = $this->db->table('periode_gaji')->where('id_periode', $slip['id_periode'])->get()->getRowArray();
            if (! $activePeriod || $activePeriod['status_periode'] !== 'TERBUKA') throw new \RuntimeException('Periode sudah ditutup. Penggajian tidak dapat difinalisasi.');
            $current = $this->db->table('slip_gaji')->where('id_slip', $id)->get()->getRowArray();
            if (! $current || $current['status_slip'] !== 'DRAFT') throw new \RuntimeException('Status slip berubah. Muat ulang halaman.');
            $this->db->table('slip_gaji')->where('id_slip', $id)->update([
                'nik_snapshot' => $livePlacement['nik'], 'nama_snapshot' => $livePlacement['nama'],
                'status_ptkp_snapshot' => $livePlacement['status_ptkp'], 'bagian_snapshot' => $livePlacement['bagian'],
                'jabatan_snapshot' => $livePlacement['nama_jabatan'], 'kode_toko_snapshot' => $livePlacement['kode_toko'],
                'nama_toko_snapshot' => $livePlacement['nama_toko'], 'kode_lokasi_snapshot' => $livePlacement['kode_lokasi'],
                'nama_lokasi_snapshot' => $livePlacement['nama_lokasi'], 'nama_koordinator_snapshot' => $livePlacement['nama_koordinator'],
                'no_npwp_snapshot' => $livePlacement['no_npwp'],
            ]);
            $this->recalculate($id);
            $freshSlip = $this->db->table('slip_gaji')->where('id_slip', $id)->get()->getRowArray();
            if (! $freshSlip || (float) $freshSlip['gaji_diterima'] < 0) throw new \RuntimeException('Gaji bersih tidak boleh negatif. Periksa kembali pendapatan dan potongan.');
            $this->db->table('slip_gaji')->where('id_slip', $id)->update(['status_slip' => 'FINAL', 'finalized_at' => date('Y-m-d H:i:s')]);
            $this->audit($id, 'FINALISASI', 'DRAFT', 'FINAL', 'Slip difinalisasi oleh Admin.');
            if ($this->db->transStatus() === false) throw new \RuntimeException('Transaksi finalisasi gagal.');
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Finalisasi slip {id} gagal: {error}', ['id' => $id, 'error' => $e->getMessage()]);
            $safeMessages = [
                'Status slip berubah. Muat ulang halaman.',
                'Periode sudah ditutup. Penggajian tidak dapat difinalisasi.',
                'Gaji bersih tidak boleh negatif. Periksa kembali pendapatan dan potongan.',
            ];
            $message = in_array($e->getMessage(), $safeMessages, true)
                ? $e->getMessage()
                : 'Finalisasi gagal. Tidak ada perubahan yang diterapkan. Periksa log aplikasi.';
            return redirect()->to(site_url('penggajian/slip/' . $id))->with('error', $message);
        }
        return redirect()->to(site_url('penggajian/slip/' . $id))->with('success', 'Slip berhasil difinalisasi dan dikunci.');
    }

    public function reopen(int $id)
    {
        $slip = $this->getSlip($id);
        $reason = trim((string) $this->request->getPost('keterangan'));
        if (! $slip || $slip['status_slip'] !== 'FINAL') return redirect()->to(site_url('penggajian'))->with('error', 'Hanya slip Final yang dapat dibuka kembali.');
        if (strlen($reason) < 5 || strlen($reason) > 500) return redirect()->back()->with('error', 'Alasan pembukaan kembali harus 5–500 karakter.');
        $period = $this->db->table('periode_gaji')->where('id_periode', $slip['id_periode'])->get()->getRowArray();
        if (! $period || $period['status_periode'] !== 'TERBUKA') return redirect()->to(site_url('penggajian'))->with('error', 'Periode sudah ditutup sehingga slip tidak dapat dibuka kembali.');
        $this->db->transBegin();
        try {
            $activePeriod = $this->db->table('periode_gaji')->where('id_periode', $slip['id_periode'])->get()->getRowArray();
            if (! $activePeriod || $activePeriod['status_periode'] !== 'TERBUKA') throw new \RuntimeException('Periode sudah ditutup.');
            $current = $this->db->table('slip_gaji')->where('id_slip', $id)->get()->getRowArray();
            if (! $current || $current['status_slip'] !== 'FINAL') throw new \RuntimeException('Status slip berubah. Muat ulang halaman.');
            $this->db->table('slip_gaji')->where('id_slip', $id)->update(['status_slip' => 'DRAFT', 'finalized_at' => null]);
            $this->audit($id, 'DIBUKA_KEMBALI', 'FINAL', 'DRAFT', $reason);
            if ($this->db->transStatus() === false) throw new \RuntimeException('Transaksi pembukaan kembali gagal.');
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Pembukaan kembali slip {id} gagal: {error}', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Slip gagal dibuka kembali. Perubahan tidak diterapkan.');
        }
        return redirect()->to(site_url('penggajian/slip/' . $id))->with('success', 'Slip dibuka kembali sebagai Draft.');
    }

    public function delete(int $id)
    {
        $slip = $this->getSlip($id);
        if (! $slip || $slip['status_slip'] !== 'DRAFT') return redirect()->to(site_url('penggajian'))->with('error', 'Hanya slip Draft yang dapat dihapus.');
        $this->db->transBegin();
        try {
            $this->db->table('riwayat_perubahan_slip')->where('id_slip', $id)->delete();
            $this->db->table('detail_slip_gaji')->where('id_slip', $id)->delete();
            $this->db->table('detail_transaksi_lain')->where('id_slip', $id)->delete();
            $this->db->table('slip_gaji')->where('id_slip', $id)->delete();
            if ($this->db->transStatus() === false) throw new \RuntimeException('Transaksi penghapusan gagal.');
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Gagal menghapus Draft slip {id}: {error}', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->to(site_url('penggajian?periode=' . $slip['id_periode']))->with('error', 'Draft tidak berhasil dihapus.');
        }
        return redirect()->to(site_url('penggajian?periode=' . $slip['id_periode']))->with('success', 'Draft slip berhasil dihapus.');
    }

    public function printSlip(int $id)
    {
        $slip = $this->getSlip($id);
        if (! $slip) return redirect()->to(site_url('penggajian'))->with('error', 'Slip tidak ditemukan.');
        $details = $this->db->table('detail_slip_gaji')->where('id_slip', $id)->orderBy('id_detail')->get()->getResultArray();
        $transactions = $this->db->table('detail_transaksi_lain')->where('id_slip', $id)->orderBy('id_detail_transaksi')->get()->getResultArray();
        $period = $this->db->table('periode_gaji')->where('id_periode', $slip['id_periode'])->get()->getRowArray();
        return view('payroll/print', compact('slip', 'details', 'transactions', 'period'));
    }

    private function getSlip(int $id): ?array
    {
        return $this->slipsQuery()->where('s.id_slip', $id)->get()->getRowArray() ?: null;
    }

    private function slipsQuery()
    {
        return $this->db->table('slip_gaji s')->select('s.*, p.bulan, p.tahun, p.status_periode')->join('periode_gaji p', 'p.id_periode=s.id_periode');
    }
}
