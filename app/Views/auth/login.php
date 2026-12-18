<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123524">
    <title>Login · WEB SLIP GAJI</title>
    <link rel="preload" as="image" href="<?= base_url('assets/images/login-office.webp') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/redesign.css') ?>?v=20261213-ui1">
    <script defer src="<?= base_url('assets/js/app.js') ?>?v=20261213-ui1"></script>
</head>
<body class="auth-page auth-login-page">
<div class="auth-layout">
    <section class="auth-showcase" aria-label="Informasi aplikasi">
        <a class="auth-brand" href="<?= site_url('login') ?>">
            <span class="brand-mark brand-mark-lg">WG</span>
            <span><strong>WEB SLIP GAJI</strong><small>Payroll Management System</small></span>
        </a>
        <div class="auth-showcase-copy">
            <span class="auth-kicker">PAYROLL MANAGEMENT SYSTEM</span>
            <h1>Pengelolaan gaji yang <em>lebih terarah.</em></h1>
            <p>Kelola data karyawan, atur komponen penghasilan, dan proses penggajian bulanan melalui satu sistem administrasi.</p>
            <div class="auth-feature-list">
                <span>Data terpusat</span>
                <span>Proses terstruktur</span>
                <span>Slip gaji A4</span>
            </div>
        </div>
        <div class="auth-showcase-foot">AKSES TERBATAS · KHUSUS ADMINISTRATOR</div>
    </section>

    <section class="auth-card auth-card-login" aria-label="Form login Admin">
        <div class="auth-brand">
            <span class="brand-mark brand-mark-lg">WG</span>
            <div><strong>WEB SLIP GAJI</strong><small>Administrator Portal</small></div>
        </div>
        <div class="auth-heading">
            <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
            <h1>Masuk ke akun Admin</h1>
            <p>Gunakan username dan password untuk melanjutkan ke dashboard.</p>
        </div>
        <?php if ($message = session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc($message) ?></div>
        <?php endif; ?>
        <?php if ($message = session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= esc($message) ?></div>
        <?php endif; ?>
        <form method="post" action="<?= site_url('login') ?>" class="form-stack" data-lock-submit>
            <?= csrf_field() ?>
            <label>Username
                <input name="username" value="<?= esc(old('username')) ?>" required maxlength="50" autocomplete="username" autofocus placeholder="Masukkan username">
            </label>
            <label>Password
                <div class="password-field">
                    <input id="loginPassword" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                    <button class="password-toggle" type="button" data-toggle-password="loginPassword" aria-label="Tampilkan password">Lihat</button>
                </div>
            </label>
            <button class="btn btn-primary btn-block auth-submit" type="submit">Masuk ke Dashboard <span aria-hidden="true">→</span></button>
        </form>
        <div class="auth-foot">Jaga kerahasiaan akun Admin. Jangan membagikan username maupun password kepada pihak lain.</div>
    </section>
</div>
</body>
</html>
