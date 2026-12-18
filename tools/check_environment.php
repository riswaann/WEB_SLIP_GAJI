<?php

/**
 * Pemeriksaan lingkungan WEB SLIP GAJI.
 * Jalankan dari terminal: php tools/check_environment.php
 * Script ini tidak membaca atau menampilkan nilai rahasia dari .env.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$requiredExtensions = ['intl', 'mbstring', 'mysqli', 'json'];
$recommendedExtensions = ['curl', 'openssl', 'fileinfo', 'dom', 'SimpleXML'];
$failed = false;

function printCheck(string $label, bool $ok, string $detail = ''): void
{
    printf("[%s] %s%s\n", $ok ? 'OK' : 'PERLU DIPERBAIKI', $label, $detail !== '' ? ' - ' . $detail : '');
}

$versionOk = version_compare(PHP_VERSION, '8.2.0', '>=');
printCheck('Versi PHP', $versionOk, PHP_VERSION . ($versionOk ? '' : ' (butuh minimal 8.2)'));
$failed = $failed || ! $versionOk;

foreach ($requiredExtensions as $extension) {
    $loaded = extension_loaded($extension);
    printCheck('Ekstensi ' . $extension, $loaded, $loaded ? 'aktif' : 'belum aktif');
    $failed = $failed || ! $loaded;
}

foreach ($recommendedExtensions as $extension) {
    $loaded = extension_loaded($extension);
    printCheck('Ekstensi opsional ' . $extension, $loaded, $loaded ? 'aktif' : 'tidak aktif');
}

$checks = [
    'Composer autoload' => is_file($root . '/vendor/autoload.php'),
    'File spark' => is_file($root . '/spark'),
    'File .env' => is_file($root . '/.env'),
    'Folder writable' => is_dir($root . '/writable') && is_writable($root . '/writable'),
    'File SQL database' => is_file($root . '/db_slip_gaji.sql'),
];

foreach ($checks as $label => $ok) {
    printCheck($label, $ok, $ok ? 'tersedia' : 'tidak ditemukan / tidak dapat ditulis');
    $failed = $failed || ! $ok;
}

if ($failed) {
    echo "\nHasil: lingkungan belum siap. Perbaiki semua pemeriksaan bertanda PERLU DIPERBAIKI, lalu jalankan ulang.\n";
    exit(1);
}

echo "\nHasil: pemeriksaan dasar lulus. Pastikan MySQL aktif dan konfigurasi database pada .env sesuai sebelum menjalankan aplikasi.\n";
exit(0);
