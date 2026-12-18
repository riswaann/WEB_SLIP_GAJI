-- =====================================================================
-- DATABASE : db_slip_gaji
-- PROJECT  : WEB SLIP GAJI
-- DBMS     : MySQL 8.x (InnoDB, utf8mb4)
-- VERSION  : Initial schema
--
-- CATATAN KEPUTUSAN:
-- 1. Pengguna aplikasi: Admin.
-- 2. Cakupan: Menengah.
-- 3. Periode penggajian: Bulanan.
-- 4. Penggajian: Massal dan individual.
-- 5. Nilai komponen default disimpan per karyawan dan dapat disesuaikan
--    untuk setiap periode. Nilai slip disimpan sebagai snapshot.
-- 6. Toko dan Lokasi adalah entitas berbeda. Satu Lokasi dapat memiliki
--    banyak Toko; setiap Toko harus ditetapkan ke satu Lokasi.
-- 7. Pemetaan lokasi untuk data Toko pada file referensi belum cukup jelas.
--    Karena pengguna meminta pemeriksaan ulang, id_lokasi sementara
--    diperbolehkan NULL. Lengkapi dan verifikasi sebelum data toko dipakai
--    untuk proses operasional/finalisasi slip.
-- 8. Lokasi AP18 - PADANG BULAN 2 berasal dari sheet 3NF. Tidak dibuat
--    lokasi baru bernama PADANG BULAN untuk AP07 tanpa verifikasi.
-- 9. SUSANTI FATTA ditempatkan pada Toko AP07 (ID Toko 1), sesuai keputusan
--    pengguna. Data ini tidak mengubah isi lokasi pada gambar slip lama.
-- 10. Status TK / 0 disimpan pada kolom status_ptkp.
-- 11. Pembayaran PDP tidak dimasukkan.
-- 12. Nominal pada contoh slip Juni 2026 tidak dimasukkan sebagai default
--     otomatis karena file sumber tidak menyatakan bahwa nominal tersebut
--     merupakan nilai default permanen.
-- 13. Akun Admin tidak dibuat dengan password bawaan. Buat akun melalui
--     aplikasi/Seeder CodeIgniter 4 menggunakan password_hash().
-- =====================================================================

CREATE DATABASE IF NOT EXISTS db_slip_gaji
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_slip_gaji;

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- 1. PENGGUNA / ADMIN
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pengguna (
    id_pengguna       BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama              VARCHAR(100) NOT NULL,
    username          VARCHAR(50) NOT NULL,
    password_hash     VARCHAR(255) NOT NULL,
    status_aktif      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    terakhir_login   DATETIME NULL,
    dibuat_pada       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pengguna),
    UNIQUE KEY uq_pengguna_username (username),
    KEY idx_pengguna_status (status_aktif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. LOKASI
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS lokasi (
    id_lokasi         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_lokasi       VARCHAR(20) NOT NULL,
    nama_lokasi       VARCHAR(100) NOT NULL,
    status_aktif      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    dibuat_pada       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_lokasi),
    UNIQUE KEY uq_lokasi_kode (kode_lokasi),
    KEY idx_lokasi_nama (nama_lokasi),
    KEY idx_lokasi_status (status_aktif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. KOORDINATOR
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS koordinator (
    id_koordinator    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_koordinator  VARCHAR(100) NOT NULL,
    status_aktif      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    dibuat_pada       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_koordinator),
    KEY idx_koordinator_nama (nama_koordinator),
    KEY idx_koordinator_status (status_aktif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. TOKO
-- id_lokasi NULL hanya untuk pemetaan yang belum diverifikasi.
-- Setelah pemetaan selesai, aplikasi harus mewajibkan id_lokasi terisi.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS toko (
    id_toko                 BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_toko               VARCHAR(20) NOT NULL,
    nama_toko               VARCHAR(100) NOT NULL,
    alamat                  VARCHAR(255) NULL,
    id_lokasi               BIGINT UNSIGNED NULL,
    id_koordinator          BIGINT UNSIGNED NULL,
    status_aktif            TINYINT UNSIGNED NOT NULL DEFAULT 1,
    dibuat_pada             DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_toko),
    UNIQUE KEY uq_toko_kode (kode_toko),
    KEY idx_toko_lokasi (id_lokasi),
    KEY idx_toko_koordinator (id_koordinator),
    KEY idx_toko_nama (nama_toko),
    KEY idx_toko_status (status_aktif),
    CONSTRAINT fk_toko_lokasi
        FOREIGN KEY (id_lokasi) REFERENCES lokasi (id_lokasi)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_toko_koordinator
        FOREIGN KEY (id_koordinator) REFERENCES koordinator (id_koordinator)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. JABATAN
-- Tunjangan jabatan adalah nilai awal/template untuk jabatan.
-- Nilai aktual penggajian tetap disimpan pada default_komponen_karyawan
-- dan detail_slip_gaji agar tidak dihitung dua kali.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS jabatan (
    id_jabatan                   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_jabatan                 VARCHAR(100) NOT NULL,
    tunjangan_jabatan_default    DECIMAL(15,2) NULL,
    status_aktif                 TINYINT UNSIGNED NOT NULL DEFAULT 1,
    dibuat_pada                  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada              DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_jabatan),
    UNIQUE KEY uq_jabatan_nama (nama_jabatan),
    KEY idx_jabatan_status (status_aktif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. KARYAWAN
-- status pada sumber TK / 0 disimpan sebagai status_ptkp.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS karyawan (
    id_karyawan       BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nik               VARCHAR(30) NOT NULL,
    nama              VARCHAR(100) NOT NULL,
    status_ptkp       VARCHAR(10) NOT NULL,
    bagian            VARCHAR(100) NULL,
    id_jabatan        BIGINT UNSIGNED NOT NULL,
    id_toko           BIGINT UNSIGNED NOT NULL,
    no_npwp           VARCHAR(25) NULL,
    tanggal_masuk     DATE NULL,
    tanggal_keluar    DATE NULL,
    status_aktif      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    dibuat_pada       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_karyawan),
    UNIQUE KEY uq_karyawan_nik (nik),
    KEY idx_karyawan_nama (nama),
    KEY idx_karyawan_jabatan (id_jabatan),
    KEY idx_karyawan_toko (id_toko),
    KEY idx_karyawan_status (status_aktif),
    CONSTRAINT fk_karyawan_jabatan
        FOREIGN KEY (id_jabatan) REFERENCES jabatan (id_jabatan)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_karyawan_toko
        FOREIGN KEY (id_toko) REFERENCES toko (id_toko)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. KOMPONEN GAJI
-- Jenis: PENDAPATAN atau POTONGAN.
-- Sifat komponen tidak dipatok di master; komponen yang memiliki baris
-- pada default_komponen_karyawan akan memiliki nilai default karyawan.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS komponen_gaji (
    id_komponen      BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_komponen    VARCHAR(30) NOT NULL,
    nama_komponen    VARCHAR(100) NOT NULL,
    jenis            ENUM('PENDAPATAN','POTONGAN') NOT NULL,
    wajib_diisi      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    urutan_tampil    SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    status_aktif     TINYINT UNSIGNED NOT NULL DEFAULT 1,
    dibuat_pada      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_komponen),
    UNIQUE KEY uq_komponen_kode (kode_komponen),
    UNIQUE KEY uq_komponen_nama_jenis (nama_komponen, jenis),
    KEY idx_komponen_jenis_status (jenis, status_aktif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 8. DEFAULT KOMPONEN PER KARYAWAN
-- Riwayat nilai default dijaga dengan rentang tanggal berlaku.
-- Aplikasi wajib mencegah rentang masa berlaku yang saling tumpang tindih.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS default_komponen_karyawan (
    id_default        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_karyawan       BIGINT UNSIGNED NOT NULL,
    id_komponen       BIGINT UNSIGNED NOT NULL,
    nominal_default   DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    berlaku_mulai     DATE NOT NULL,
    berlaku_sampai    DATE NULL,
    dibuat_oleh       BIGINT UNSIGNED NULL,
    dibuat_pada       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_default),
    UNIQUE KEY uq_default_mulai (id_karyawan, id_komponen, berlaku_mulai),
    KEY idx_default_karyawan_komponen_tanggal (id_karyawan, id_komponen, berlaku_mulai, berlaku_sampai),
    KEY idx_default_pembuat (dibuat_oleh),
    CONSTRAINT fk_default_karyawan
        FOREIGN KEY (id_karyawan) REFERENCES karyawan (id_karyawan)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_default_komponen
        FOREIGN KEY (id_komponen) REFERENCES komponen_gaji (id_komponen)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_default_pembuat
        FOREIGN KEY (dibuat_oleh) REFERENCES pengguna (id_pengguna)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 9. PERIODE GAJI (BULANAN)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS periode_gaji (
    id_periode       BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    bulan            TINYINT UNSIGNED NOT NULL,
    tahun            SMALLINT UNSIGNED NOT NULL,
    status_periode   ENUM('TERBUKA','DITUTUP') NOT NULL DEFAULT 'TERBUKA',
    catatan          VARCHAR(255) NULL,
    dibuat_pada      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_periode),
    UNIQUE KEY uq_periode_bulan_tahun (tahun, bulan),
    KEY idx_periode_status (status_periode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10. SLIP GAJI
-- Snapshot identitas/penempatan menjaga slip lama tetap konsisten.
-- Satu karyawan hanya boleh memiliki satu slip untuk satu periode.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS slip_gaji (
    id_slip                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nomor_slip               VARCHAR(50) NOT NULL,
    id_karyawan              BIGINT UNSIGNED NOT NULL,
    id_periode               BIGINT UNSIGNED NOT NULL,
    id_pengguna              BIGINT UNSIGNED NOT NULL,

    nik_snapshot             VARCHAR(30) NOT NULL,
    nama_snapshot            VARCHAR(100) NOT NULL,
    status_ptkp_snapshot     VARCHAR(10) NOT NULL,
    bagian_snapshot          VARCHAR(100) NULL,
    jabatan_snapshot         VARCHAR(100) NOT NULL,
    kode_toko_snapshot       VARCHAR(20) NOT NULL,
    nama_toko_snapshot      VARCHAR(100) NOT NULL,
    kode_lokasi_snapshot     VARCHAR(20) NULL,
    nama_lokasi_snapshot     VARCHAR(100) NULL,
    nama_koordinator_snapshot VARCHAR(100) NULL,
    no_npwp_snapshot         VARCHAR(25) NULL,

    gaji_bruto               DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    total_potongan           DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    gaji_diterima            DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    saldo_nsb                DECIMAL(15,2) NULL,
    status_slip              ENUM('DRAFT','FINAL') NOT NULL DEFAULT 'DRAFT',
    catatan                  TEXT NULL,
    dibuat_pada              DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    finalized_at             DATETIME NULL,

    PRIMARY KEY (id_slip),
    UNIQUE KEY uq_slip_nomor (nomor_slip),
    UNIQUE KEY uq_slip_karyawan_periode (id_karyawan, id_periode),
    KEY idx_slip_periode_status (id_periode, status_slip),
    KEY idx_slip_pengguna (id_pengguna),
    CONSTRAINT fk_slip_karyawan
        FOREIGN KEY (id_karyawan) REFERENCES karyawan (id_karyawan)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_slip_periode
        FOREIGN KEY (id_periode) REFERENCES periode_gaji (id_periode)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_slip_pengguna
        FOREIGN KEY (id_pengguna) REFERENCES pengguna (id_pengguna)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 11. DETAIL SLIP GAJI
-- Berisi nilai aktual per komponen pada bulan tersebut (snapshot).
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS detail_slip_gaji (
    id_detail        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_slip          BIGINT UNSIGNED NOT NULL,
    id_komponen      BIGINT UNSIGNED NOT NULL,
    nama_snapshot    VARCHAR(100) NOT NULL,
    jenis_snapshot   ENUM('PENDAPATAN','POTONGAN') NOT NULL,
    nominal          DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    sumber_nilai     ENUM('DEFAULT','MANUAL') NOT NULL DEFAULT 'DEFAULT',
    dibuat_pada      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_detail),
    UNIQUE KEY uq_detail_slip_komponen (id_slip, id_komponen),
    KEY idx_detail_komponen (id_komponen),
    CONSTRAINT fk_detail_slip
        FOREIGN KEY (id_slip) REFERENCES slip_gaji (id_slip)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_detail_komponen
        FOREIGN KEY (id_komponen) REFERENCES komponen_gaji (id_komponen)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 12. DETAIL TRANSAKSI LAIN
-- Satu slip dapat memiliki banyak transaksi tambahan.
-- Transaksi tambahan ikut dihitung sesuai jenis_transaksi.
-- Saldo NSB bukan transaksi otomatis dan disimpan terpisah di slip_gaji.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS detail_transaksi_lain (
    id_detail_transaksi BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_slip             BIGINT UNSIGNED NOT NULL,
    deskripsi           VARCHAR(255) NOT NULL,
    jenis_transaksi     ENUM('PENDAPATAN','POTONGAN') NOT NULL DEFAULT 'POTONGAN',
    nominal             DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    dibuat_pada         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_detail_transaksi),
    KEY idx_transaksi_slip (id_slip),
    KEY idx_transaksi_jenis (jenis_transaksi),
    CONSTRAINT fk_transaksi_slip
        FOREIGN KEY (id_slip) REFERENCES slip_gaji (id_slip)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 13. RIWAYAT PERUBAHAN SLIP
-- Mencatat pembuatan, perubahan, finalisasi, dan pembukaan kembali.
-- Perubahan slip FINAL harus disertai keterangan Admin.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS riwayat_perubahan_slip (
    id_riwayat       BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_slip          BIGINT UNSIGNED NOT NULL,
    id_pengguna      BIGINT UNSIGNED NOT NULL,
    aksi             ENUM('DIBUAT','DIUBAH','FINALISASI','DIBUKA_KEMBALI','DIBATALKAN') NOT NULL,
    status_sebelum   ENUM('DRAFT','FINAL') NULL,
    status_sesudah   ENUM('DRAFT','FINAL') NULL,
    keterangan       VARCHAR(500) NULL,
    dibuat_pada      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_riwayat),
    KEY idx_riwayat_slip_tanggal (id_slip, dibuat_pada),
    KEY idx_riwayat_pengguna (id_pengguna),
    CONSTRAINT fk_riwayat_slip
        FOREIGN KEY (id_slip) REFERENCES slip_gaji (id_slip)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_riwayat_pengguna
        FOREIGN KEY (id_pengguna) REFERENCES pengguna (id_pengguna)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- DATA MASTER AWAL DARI SHEET 3NF_Gabungan
-- INSERT IGNORE membuat bagian seed aman dijalankan ulang dan tidak
-- menimpa perubahan data yang telah dilakukan Admin.
-- =====================================================================

-- Lokasi yang benar-benar tercantum pada tabel Lokasi di file Excel.
INSERT IGNORE INTO lokasi (id_lokasi, kode_lokasi, nama_lokasi, status_aktif)
VALUES
    (1, 'AP18', 'PADANG BULAN 2', 1);

INSERT IGNORE INTO koordinator (id_koordinator, nama_koordinator, status_aktif)
VALUES
    (1, 'SIGIT SURYO NUGROHO', 1),
    (2, 'AGUS', 1),
    (3, 'MADHIL', 1);

-- Pemetaan id_lokasi sengaja NULL karena hubungan setiap toko ke lokasi
-- belum dapat dipastikan dari file referensi. Jangan isi otomatis hanya
-- karena kode toko dan kode lokasi terlihat sama.
INSERT IGNORE INTO toko
    (id_toko, kode_toko, nama_toko, alamat, id_lokasi, id_koordinator, status_aktif)
VALUES
    (1, 'AP07', 'Padang Bulan', 'Padang Bulan', NULL, 1, 1),
    (2, 'AP18', 'Padang Bulan 2', 'Padang Bulan', NULL, 1, 1),
    (3, 'AP19', 'Waena', 'Waena', NULL, 1, 1),
    (4, 'AP20', 'Abepura', 'Abepura', NULL, 3, 1),
    (5, 'AP21', 'Tasangkapura', 'Tasangkapura', NULL, 2, 1),
    (6, 'AP22', 'Polimak', 'Polimak', NULL, 2, 1),
    (7, 'AP23', 'Gerilyawan', 'Gerilyawan', NULL, 3, 1);

INSERT IGNORE INTO jabatan
    (id_jabatan, nama_jabatan, tunjangan_jabatan_default, status_aktif)
VALUES
    (1, 'Crew', NULL, 1),
    (2, 'Merchandiser', NULL, 1),
    (3, 'Assistant Chief Of Store', NULL, 1),
    (4, 'Chief Of Store', 131452.00, 1);

-- Data contoh karyawan sesuai keputusan pengguna: SUSANTI FATTA ditempatkan
-- di AP07 (ID Toko 1). Status aktif adalah nilai awal untuk data demo dan
-- dapat diubah Admin sesuai kondisi data sebenarnya.
INSERT IGNORE INTO karyawan
    (id_karyawan, nik, nama, status_ptkp, bagian, id_jabatan, id_toko,
     no_npwp, tanggal_masuk, tanggal_keluar, status_aktif)
VALUES
    (1, '0223093367', 'SUSANTI FATTA', 'TK/0', 'AREA (BRANCH)', 4, 1,
     '501350193952000', NULL, NULL, 1);

INSERT IGNORE INTO komponen_gaji
    (id_komponen, kode_komponen, nama_komponen, jenis, wajib_diisi, urutan_tampil, status_aktif)
VALUES
    (1, 'GAJI_POKOK', 'Gaji Pokok', 'PENDAPATAN', 1, 1, 1),
    (2, 'TUNJANGAN_MAKAN', 'Tunjangan Makan', 'PENDAPATAN', 0, 2, 1),
    (3, 'TUNJANGAN_JABATAN', 'Tunjangan Jabatan', 'PENDAPATAN', 0, 3, 1),
    (4, 'PPH21', 'PPh21', 'POTONGAN', 0, 10, 1),
    (5, 'THT', 'THT', 'POTONGAN', 0, 11, 1),
    (6, 'POT_NSB_HUTANG', 'Potongan NSB/Hutang', 'POTONGAN', 0, 12, 1),
    (7, 'BPJS_KESEHATAN', 'BPJS Kesehatan', 'POTONGAN', 0, 13, 1),
    (8, 'BPJS_PENSIUN', 'BPJS Pensiun', 'POTONGAN', 0, 14, 1);

-- Tidak ada nilai default karyawan yang di-seed di sini. Nilai pada contoh
-- slip Juni 2026 adalah nominal aktual dalam slip, bukan bukti bahwa nilai
-- itu merupakan default yang berlaku untuk periode-periode berikutnya.
-- Admin dapat mengisi nilai default dari menu Pengaturan Komponen Gaji.

-- Tidak ada data pembayaran PDP, sesuai keputusan pengguna.
-- Tidak ada akun Admin bawaan; buat akun dengan password yang di-hash.

-- =====================================================================
-- PEMERIKSAAN SETELAH IMPORT (jalankan manual bila diperlukan):
-- SELECT * FROM lokasi;
-- SELECT id_toko, kode_toko, nama_toko, id_lokasi FROM toko ORDER BY id_toko;
-- SELECT nik, nama, status_ptkp, id_toko FROM karyawan;
-- SELECT * FROM komponen_gaji ORDER BY urutan_tampil;
-- =====================================================================
