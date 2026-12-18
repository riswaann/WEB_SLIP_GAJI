-- =============================================================
-- KOSONGKAN DATA WEB SLIP GAJI
-- PERINGATAN: script ini menghapus SEMUA isi tabel termasuk akun Admin.
-- Jalankan hanya jika benar-benar ingin memulai dari nol.
-- Struktur tabel, indeks, dan foreign key TIDAK dihapus.
-- Setelah dijalankan, buat ulang akun Admin melalui halaman /setup.
-- =============================================================
USE db_slip_gaji;

SET FOREIGN_KEY_CHECKS = 0;

TRUNCATE TABLE riwayat_perubahan_slip;
TRUNCATE TABLE detail_transaksi_lain;
TRUNCATE TABLE detail_slip_gaji;
TRUNCATE TABLE slip_gaji;
TRUNCATE TABLE periode_gaji;
TRUNCATE TABLE default_komponen_karyawan;
TRUNCATE TABLE komponen_gaji;
TRUNCATE TABLE karyawan;
TRUNCATE TABLE jabatan;
TRUNCATE TABLE toko;
TRUNCATE TABLE koordinator;
TRUNCATE TABLE lokasi;
TRUNCATE TABLE pengguna;

SET FOREIGN_KEY_CHECKS = 1;

-- Verifikasi: semua hasil berikut seharusnya bernilai 0.
SELECT 'pengguna' AS tabel, COUNT(*) AS jumlah FROM pengguna
UNION ALL SELECT 'lokasi', COUNT(*) FROM lokasi
UNION ALL SELECT 'koordinator', COUNT(*) FROM koordinator
UNION ALL SELECT 'toko', COUNT(*) FROM toko
UNION ALL SELECT 'jabatan', COUNT(*) FROM jabatan
UNION ALL SELECT 'karyawan', COUNT(*) FROM karyawan
UNION ALL SELECT 'komponen_gaji', COUNT(*) FROM komponen_gaji
UNION ALL SELECT 'default_komponen_karyawan', COUNT(*) FROM default_komponen_karyawan
UNION ALL SELECT 'periode_gaji', COUNT(*) FROM periode_gaji
UNION ALL SELECT 'slip_gaji', COUNT(*) FROM slip_gaji
UNION ALL SELECT 'detail_slip_gaji', COUNT(*) FROM detail_slip_gaji
UNION ALL SELECT 'detail_transaksi_lain', COUNT(*) FROM detail_transaksi_lain
UNION ALL SELECT 'riwayat_perubahan_slip', COUNT(*) FROM riwayat_perubahan_slip;
