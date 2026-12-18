<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php
$selectedPeriodLabel = 'Belum dipilih';
foreach ($periods as $periodOption) {
    if ((string) $periodOption['id_periode'] === (string) $periodId) {
        $selectedPeriodLabel = sprintf('%02d/%d', $periodOption['bulan'], $periodOption['tahun']);
        break;
    }
}
?>
<div class="report-page">
<div class="page-heading"><div><span class="eyebrow">PELAPORAN</span><h1>Laporan Penggajian</h1><p>Rekap hasil penggajian berdasarkan periode bulanan.</p></div><div class="heading-actions"><a class="btn btn-secondary" href="<?= site_url('laporan/csv?periode=' . $periodId) ?>" <?= $periodId ? '' : 'aria-disabled="true"' ?>>↓ Unduh CSV / Excel</a><button class="btn btn-primary" type="button" onclick="window.print()">Cetak Laporan</button></div></div>
<div class="report-print-period">Periode penggajian: <strong><?= esc($selectedPeriodLabel) ?></strong></div>
<div class="panel form-panel report-filter-panel"><form method="get" action="<?= site_url('laporan') ?>" class="inline-form"><label class="form-field"><span>Pilih Periode</span><select name="periode" onchange="this.form.submit()"><option value="">Pilih periode</option><?php foreach ($periods as $p): ?><option value="<?= $p['id_periode'] ?>" <?= $periodId == $p['id_periode'] ? 'selected' : '' ?>><?= esc(sprintf('%02d/%d', $p['bulan'], $p['tahun'])) ?></option><?php endforeach; ?></select></label><button class="btn btn-secondary" type="submit">Tampilkan</button></form></div>
<div class="stats-grid report-stats"><div class="stat-card"><div class="stat-icon green">▤</div><div><span>Jumlah Slip</span><strong><?= number_format($summary['count'],0,',','.') ?></strong><small>Slip pada periode</small></div></div><div class="stat-card"><div class="stat-icon blue">＋</div><div><span>Total Pendapatan</span><strong class="stat-money">Rp <?= number_format($summary['bruto'],0,',','.') ?></strong><small>Gaji bruto</small></div></div><div class="stat-card"><div class="stat-icon amber">−</div><div><span>Total Potongan</span><strong class="stat-money">Rp <?= number_format($summary['potongan'],0,',','.') ?></strong><small>Seluruh potongan</small></div></div><div class="stat-card"><div class="stat-icon mint">Rp</div><div><span>Total Gaji Bersih</span><strong class="stat-money">Rp <?= number_format($summary['netto'],0,',','.') ?></strong><small>Gaji diterima</small></div></div></div>
<div class="panel"><div class="panel-head"><div><h2>Rincian Penggajian</h2><p>Data gaji per karyawan sesuai periode terpilih.</p></div></div><div class="table-wrap"><table><thead><tr><th>NIK</th><th>Nama</th><th>Jabatan</th><th>Toko</th><th>Bruto</th><th>Potongan</th><th>Bersih</th><th>Status</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td class="mono"><?= esc($r['nik_snapshot']) ?></td><td><strong><?= esc($r['nama_snapshot']) ?></strong></td><td><?= esc($r['jabatan_snapshot']) ?></td><td><?= esc($r['kode_toko_snapshot']) ?></td><td class="money">Rp <?= number_format((float)$r['gaji_bruto'],0,',','.') ?></td><td class="money">Rp <?= number_format((float)$r['total_potongan'],0,',','.') ?></td><td class="money strong">Rp <?= number_format((float)$r['gaji_diterima'],0,',','.') ?></td><td><span class="status <?= $r['status_slip'] === 'FINAL' ? 'status-final' : 'status-draft' ?>"><?= esc($r['status_slip']) ?></span></td></tr><?php endforeach; ?></tbody></table></div><?php if (! $rows): ?><div class="empty-state compact"><strong>Belum ada data laporan</strong><p>Pilih periode yang sudah memiliki slip gaji.</p></div><?php endif; ?></div>
</div>
<?= $this->endSection() ?>
