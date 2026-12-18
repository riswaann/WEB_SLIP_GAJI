<?php

namespace App\Controllers;

class Reports extends BaseController
{
    public function index()
    {
        $periods = $this->db->table('periode_gaji')->orderBy('tahun', 'DESC')->orderBy('bulan', 'DESC')->get()->getResultArray();
        $periodId = (int) ($this->request->getGet('periode') ?? ($periods[0]['id_periode'] ?? 0));
        $rows = $periodId ? $this->reportQuery($periodId)->get()->getResultArray() : [];
        $summary = ['count' => count($rows), 'bruto' => 0.0, 'potongan' => 0.0, 'netto' => 0.0];
        foreach ($rows as $r) { $summary['bruto'] += (float)$r['gaji_bruto']; $summary['potongan'] += (float)$r['total_potongan']; $summary['netto'] += (float)$r['gaji_diterima']; }
        return view('reports/index', compact('periods', 'periodId', 'rows', 'summary'));
    }

    public function csv()
    {
        $periodId = (int) $this->request->getGet('periode');
        if (! $periodId) return redirect()->to(site_url('laporan'))->with('error', 'Pilih periode terlebih dahulu.');
        $rows = $this->reportQuery($periodId)->get()->getResultArray();
        $period = $this->db->table('periode_gaji')->where('id_periode', $periodId)->get()->getRowArray();
        if (! $period) return redirect()->to(site_url('laporan'))->with('error', 'Periode tidak ditemukan.');
        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['Nomor Slip', 'NIK', 'Nama', 'Jabatan', 'Toko', 'Lokasi', 'Gaji Bruto', 'Total Potongan', 'Gaji Diterima', 'Status']);
        foreach ($rows as $r) fputcsv($out, array_map(static function ($value) { $value = (string) ($value ?? ''); return preg_match('/^[=+@\-\t\r]/', $value) ? "'" . $value : $value; }, [$r['nomor_slip'], $r['nik_snapshot'], $r['nama_snapshot'], $r['jabatan_snapshot'], $r['kode_toko_snapshot'] . ' - ' . $r['nama_toko_snapshot'], $r['nama_lokasi_snapshot'], $r['gaji_bruto'], $r['total_potongan'], $r['gaji_diterima'], $r['status_slip']]));
        rewind($out); $csv = "\xEF\xBB\xBF" . stream_get_contents($out); fclose($out);
        $filename = sprintf('laporan-penggajian-%04d-%02d.csv', $period['tahun'], $period['bulan']);
        return $this->response->setHeader('Content-Type', 'text/csv; charset=UTF-8')->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')->setBody($csv);
    }

    private function reportQuery(int $periodId)
    {
        return $this->db->table('slip_gaji s')->select('s.*')->where('s.id_periode', $periodId)->orderBy('s.nama_snapshot');
    }
}
