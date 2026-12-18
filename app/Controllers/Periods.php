<?php

namespace App\Controllers;

class Periods extends BaseController
{
    public function index()
    {
        $rows = $this->db->table('periode_gaji p')->select('p.*, COUNT(s.id_slip) jumlah_slip, COALESCE(SUM(s.gaji_diterima),0) total_gaji')
            ->join('slip_gaji s', 's.id_periode=p.id_periode', 'left')->groupBy('p.id_periode')->orderBy('p.tahun', 'DESC')->orderBy('p.bulan', 'DESC')->get()->getResultArray();
        return view('period/index', ['rows' => $rows]);
    }

    public function save()
    {
        if (! $this->validate(['bulan' => 'required|integer|greater_than[0]|less_than[13]', 'tahun' => 'required|integer|greater_than[2000]|less_than[2200]'])) {
            return redirect()->back()->withInput()->with('error', 'Pilih bulan dan tahun penggajian yang valid.');
        }
        $month = (int) $this->request->getPost('bulan');
        $year = (int) $this->request->getPost('tahun');
        try {
            $exists = $this->db->table('periode_gaji')->where('bulan', $month)->where('tahun', $year)->countAllResults();
            if ($exists) return redirect()->to(site_url('periode'))->with('error', 'Periode tersebut sudah tersedia.');
            $this->db->table('periode_gaji')->insert(['bulan' => $month, 'tahun' => $year, 'status_periode' => 'TERBUKA']);
            return redirect()->to(site_url('periode'))->with('success', 'Periode penggajian berhasil dibuat.');
        } catch (\Throwable $e) {
            log_message('error', 'Gagal membuat periode: {error}', ['error' => $e->getMessage()]);
            return redirect()->to(site_url('periode'))->with('error', 'Periode gagal dibuat.');
        }
    }

    public function toggle(int $id)
    {
        $period = $this->db->table('periode_gaji')->where('id_periode', $id)->get()->getRowArray();
        if (! $period) return redirect()->to(site_url('periode'))->with('error', 'Periode tidak ditemukan.');
        $next = $period['status_periode'] === 'TERBUKA' ? 'DITUTUP' : 'TERBUKA';
        if ($next === 'DITUTUP') {
            $draft = $this->db->table('slip_gaji')->where('id_periode', $id)->where('status_slip', 'DRAFT')->countAllResults();
            if ($draft > 0) return redirect()->to(site_url('periode'))->with('error', 'Periode belum dapat ditutup karena masih ada slip Draft.');
        }
        $this->db->table('periode_gaji')->where('id_periode', $id)->update(['status_periode' => $next]);
        return redirect()->to(site_url('periode'))->with('success', 'Status periode berhasil diubah.');
    }
}
