<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $periods = $this->db->table('periode_gaji')->orderBy('tahun', 'DESC')->orderBy('bulan', 'DESC')->get()->getResultArray();
        $selectedId = (int) ($this->request->getGet('periode') ?? ($periods[0]['id_periode'] ?? 0));
        $selected = null;
        foreach ($periods as $period) {
            if ((int) $period['id_periode'] === $selectedId) { $selected = $period; break; }
        }
        $slips = $selectedId ? $this->db->table('slip_gaji')->where('id_periode', $selectedId) : $this->db->table('slip_gaji')->where('id_slip', 0);
        $stats = [
            'karyawan' => $this->db->table('karyawan')->where('status_aktif', 1)->countAllResults(),
            'slip' => (clone $slips)->countAllResults(),
            'draft' => (clone $slips)->where('status_slip', 'DRAFT')->countAllResults(),
            'total' => (float) ((clone $slips)->selectSum('gaji_diterima')->get()->getRowArray()['gaji_diterima'] ?? 0),
            'toko_belum_dipetakan' => (int) $this->db->table('toko')->where('status_aktif', 1)->where('id_lokasi', null)->countAllResults(),
        ];
        $recent = $this->db->table('slip_gaji s')->select('s.*, p.bulan, p.tahun')->join('periode_gaji p', 'p.id_periode=s.id_periode')->orderBy('s.dibuat_pada', 'DESC')->limit(8)->get()->getResultArray();
        $monthly = $this->db->table('periode_gaji p')->select('p.bulan,p.tahun,COUNT(s.id_slip) jumlah,COALESCE(SUM(s.gaji_diterima),0) total')->join('slip_gaji s', 's.id_periode=p.id_periode', 'left')->groupBy('p.id_periode')->orderBy('p.tahun', 'DESC')->orderBy('p.bulan', 'DESC')->limit(6)->get()->getResultArray();
        return view('dashboard/index', compact('periods', 'selectedId', 'selected', 'stats', 'recent', 'monthly'));
    }
}
