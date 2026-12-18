<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123524">
    <title><?= esc($title ?? 'Dashboard') ?> · WEB SLIP GAJI</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/redesign.css') ?>?v=20261213-ui1">
    <script defer src="<?= base_url('assets/js/app.js') ?>?v=20261213-ui1"></script>
</head>
<body class="app-page">
<div class="app-shell" id="appShell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="<?= site_url('dashboard') ?>">
            <span class="brand-mark">WG</span>
            <span class="brand-copy"><strong>WEB SLIP GAJI</strong><small>Payroll Management</small></span>
        </a>
        <div class="sidebar-label">MENU UTAMA</div>
        <nav class="side-nav">
            <a class="nav-link <?= url_is('dashboard*') ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>"><span>▦</span><b>Dashboard</b></a>
            <div class="sidebar-label">MASTER DATA</div>
            <a class="nav-link <?= url_is('master/karyawan*') ? 'active' : '' ?>" href="<?= site_url('master/karyawan') ?>"><span>♙</span><b>Data Karyawan</b></a>
            <a class="nav-link <?= url_is('master/jabatan*') ? 'active' : '' ?>" href="<?= site_url('master/jabatan') ?>"><span>▣</span><b>Data Jabatan</b></a>
            <a class="nav-link <?= url_is('master/toko*') ? 'active' : '' ?>" href="<?= site_url('master/toko') ?>"><span>⌂</span><b>Data Toko</b></a>
            <a class="nav-link <?= url_is('master/lokasi*') ? 'active' : '' ?>" href="<?= site_url('master/lokasi') ?>"><span>⌖</span><b>Data Lokasi</b></a>
            <a class="nav-link <?= url_is('master/koordinator*') ? 'active' : '' ?>" href="<?= site_url('master/koordinator') ?>"><span>♧</span><b>Koordinator</b></a>
            <div class="sidebar-label">PENGATURAN GAJI</div>
            <a class="nav-link <?= url_is('master/komponen*') ? 'active' : '' ?>" href="<?= site_url('master/komponen') ?>"><span>◇</span><b>Komponen Gaji</b></a>
            <a class="nav-link <?= url_is('default-gaji*') ? 'active' : '' ?>" href="<?= site_url('default-gaji') ?>"><span>◈</span><b>Pengaturan Gaji Karyawan</b></a>
            <div class="sidebar-label">PENGGAJIAN</div>
            <a class="nav-link <?= url_is('periode*') ? 'active' : '' ?>" href="<?= site_url('periode') ?>"><span>▦</span><b>Periode Gaji</b></a>
            <a class="nav-link <?= url_is('penggajian*') ? 'active' : '' ?>" href="<?= site_url('penggajian') ?>"><span>▤</span><b>Proses Penggajian</b></a>
            <div class="sidebar-label">PELAPORAN</div>
            <a class="nav-link <?= url_is('laporan*') ? 'active' : '' ?>" href="<?= site_url('laporan') ?>"><span>▥</span><b>Laporan Penggajian</b></a>
            <div class="sidebar-label">AKUN</div>
            <a class="nav-link <?= url_is('pengaturan*') ? 'active' : '' ?>" href="<?= site_url('pengaturan') ?>"><span>⚙</span><b>Pengaturan Akun</b></a>
        </nav>
        <div class="sidebar-bottom"><div class="admin-chip"><span class="avatar">A</span><span><strong><?= esc(session()->get('admin_name') ?? 'Admin') ?></strong><small>Administrator</small></span></div></div>
    </aside>
    <div class="main-area">
        <header class="topbar">
            <button class="icon-button sidebar-toggle" type="button" data-sidebar-toggle aria-label="Buka atau ciutkan menu navigasi" title="Buka / ciutkan menu">☰</button>
            <div class="topbar-title"><span class="eyebrow">PAYROLL MANAGEMENT SYSTEM</span><strong><?= esc($title ?? 'Dashboard') ?></strong></div>
            <div class="topbar-right"><span class="topbar-date"><?= esc(date('d M Y')) ?></span><div class="topbar-user"><span class="avatar">A</span><span><?= esc(session()->get('admin_name') ?? 'Admin') ?></span></div><form method="post" action="<?= site_url('logout') ?>"><?= csrf_field() ?><button class="btn btn-danger-ghost btn-sm" type="submit" title="Keluar dari akun Admin">↪ Keluar</button></form></div>
        </header>
        <main class="content">
            <?php if ($message = session()->getFlashdata('success')): ?><div class="alert alert-success" data-dismiss><?= esc($message) ?><button type="button" class="alert-close" data-close>×</button></div><?php endif; ?>
            <?php if ($message = session()->getFlashdata('error')): ?><div class="alert alert-error" data-dismiss><?= esc($message) ?><button type="button" class="alert-close" data-close>×</button></div><?php endif; ?>
            <?php if ($message = session()->getFlashdata('warning')): ?><div class="alert alert-warning" data-dismiss><?= esc($message) ?><button type="button" class="alert-close" data-close>×</button></div><?php endif; ?>
            <?= $this->renderSection('content') ?>
        </main>
        <footer class="footer">WEB SLIP GAJI <span>•</span> Payroll Management System</footer>
    </div>
</div>
</body>
</html>
