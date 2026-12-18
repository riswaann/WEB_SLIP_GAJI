# Daftar Pengujian WEB SLIP GAJI

Gunakan setelah SQL diimpor dan konfigurasi PHP/MySQL pada komputer lokal siap.

| No. | Skenario | Hasil yang diharapkan |
|---:|---|---|
| 1 | Buka aplikasi sebelum Admin dibuat | Diarahkan ke Setup Admin pertama |
| 2 | Buat Admin pertama | Data tersimpan dan password tersimpan dalam bentuk hash |
| 3 | Login dengan password salah | Login ditolak dan pesan umum ditampilkan |
| 4 | Akses dashboard tanpa login | Dialihkan ke halaman login |
| 5 | Tambah/edit master lokasi, toko, jabatan, koordinator, karyawan | Data tersimpan dengan validasi dan relasi yang sesuai |
| 6 | Simpan kode/NIK yang sudah digunakan | Database menolak duplikasi dan aplikasi menampilkan pesan |
| 7 | Hapus master yang masih direferensikan transaksi | Penghapusan ditolak; data dapat dinonaktifkan |
| 8 | Tambah dua default dengan rentang tumpang tindih | Aplikasi menolak rentang yang tumpang tindih |
| 9 | Buat periode yang sama dua kali | Periode kedua ditolak |
| 10 | Proses gaji massal | Draft dibuat hanya untuk karyawan aktif yang belum punya slip pada periode itu |
| 11 | Proses gaji individual | Hanya karyawan yang dipilih diproses |
| 12 | Jalankan proses pada periode yang sudah tertutup | Proses ditolak |
| 13 | Simpan komponen dan transaksi Draft | Detail tersimpan dan bruto/potongan/netto dihitung ulang |
| 14 | Masukkan komponen yang sama dua kali | Penyimpanan ditolak |
| 15 | Finalisasi tanpa Gaji Pokok wajib | Finalisasi ditolak |
| 16 | Finalisasi ketika toko belum dipetakan ke Lokasi | Finalisasi ditolak |
| 17 | Petakan toko ke lokasi lalu finalisasi | Snapshot penempatan diperbarui dan slip menjadi Final |
| 18 | Edit slip Final tanpa membuka kembali | Tidak diizinkan |
| 19 | Buka kembali slip Final tanpa alasan | Ditolak |
| 20 | Buka kembali slip Final dengan alasan | Slip menjadi Draft dan riwayat dicatat |
| 21 | Cetak slip | Layout cetak A4 portrait tampil dan dapat disimpan sebagai PDF dari browser |
| 22 | Ekspor laporan CSV | CSV dapat dibuka dengan Microsoft Excel |

Catat hasil aktual pengujian di komputer pengguna sebelum memasukkan data gaji produksi.


## Pengujian tambahan setelah penyempurnaan

| No. | Skenario | Hasil yang diharapkan |
|---:|---|---|
| 23 | Terdapat Toko aktif tanpa Lokasi | Dashboard dan Data Toko menampilkan peringatan jumlah toko yang belum dipetakan |
| 24 | Simpan rincian Draft dengan data valid | Rincian, total perhitungan, dan riwayat perubahan tersimpan bersama |
| 25 | Simpan rincian Draft mengalami kegagalan database | Perubahan dibatalkan; rincian lama tidak terhapus sebagian dan riwayat tidak bertambah |
| 26 | Finalisasi gagal karena syarat belum lengkap | Status tetap Draft dan snapshot/riwayat finalisasi tidak berubah sebagian |
| 27 | Finalisasi berhasil | Snapshot terbaru, total hitung ulang, status FINAL, dan riwayat finalisasi tersimpan bersama |
| 28 | Buka kembali slip Final dengan alasan valid | Status kembali Draft dan alasan tersimpan dalam riwayat pada transaksi yang sama |
| 29 | Penghapusan Draft mengalami kegagalan database | Penghapusan dibatalkan dan slip tetap dapat dibuka |

| 30 | Logout lalu tekan tombol Back browser | Halaman penggajian tidak menampilkan kembali data sensitif dari cache; pengguna perlu login kembali |
