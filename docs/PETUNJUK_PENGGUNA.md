# Petunjuk Pengguna WEB SLIP GAJI

## Dashboard
Dashboard menampilkan jumlah karyawan aktif, jumlah slip pada periode terpilih, jumlah Draft, total gaji bersih, ringkasan periode, dan aktivitas terbaru.

## Master Data
Kelola Lokasi, Koordinator, Toko, Jabatan, Karyawan, dan Komponen Gaji. Kode lokasi, kode toko, kode komponen, nama jabatan, dan NIK harus unik sesuai batasan database. Data master yang sudah digunakan transaksi tidak dapat dihapus; ubah statusnya menjadi Nonaktif.

**Pemetaan Toko:** setiap toko perlu dihubungkan ke Lokasi yang benar. Data sumber belum memastikan lokasi AP07. Admin harus memverifikasi dan memilih lokasi sebenarnya pada menu Data Toko. Jangan mengisi lokasi berdasarkan kemiripan kode saja.

## Default Gaji Karyawan
Tambah baris default untuk setiap komponen, karyawan, nominal, dan masa berlaku. Masa berlaku komponen yang sama untuk karyawan yang sama tidak boleh saling tumpang tindih. Untuk mengganti nilai mulai periode tertentu, akhiri masa berlaku nilai lama pada tanggal sebelumnya, lalu buat baris nilai baru.

## Periode Gaji
Buat periode bulanan satu kali untuk setiap kombinasi bulan dan tahun. Periode dapat ditutup setelah tidak ada slip Draft. Periode tertutup dapat dibuka kembali oleh Admin.

## Proses Penggajian
Pilih periode terbuka dan pilih metode Massal atau Individual. Proses massal membuat Draft hanya bagi karyawan aktif yang belum memiliki slip pada periode itu. Nilai default diambil pada tanggal pertama bulan penggajian. Jika tidak tersedia, Admin dapat menambahkan komponen secara manual pada halaman slip.

## Mengubah Draft
Buka detail slip. Tambahkan komponen pendapatan/potongan, ubah nominal, dan tambahkan transaksi lain. Saldo NSB merupakan informasi dan tidak otomatis dijumlahkan sebagai potongan. Simpan sebagai Draft untuk pemeriksaan lebih lanjut.

## Pemeriksaan kelengkapan data toko
Dashboard dan halaman Data Toko menampilkan peringatan bila ada Toko aktif yang belum dipetakan ke Lokasi. Selesaikan pemetaan berdasarkan data yang benar sebelum finalisasi. Sistem tidak menebak Lokasi dari kode toko.

## Finalisasi dan koreksi
Sebelum finalisasi, lengkapi komponen wajib dan pastikan toko sudah memiliki lokasi. Slip Final terkunci. Penyimpanan rincian, perubahan status, dan catatan riwayat dilakukan dalam transaksi database yang sama agar tidak meninggalkan status/riwayat yang setengah tersimpan. Bila perlu koreksi, masukkan alasan pada form Buka Kembali; slip kembali menjadi Draft dan tindakan tersebut masuk riwayat.

## Cetak Slip
Pilih Pratinjau/Cetak. Gunakan kertas A4 portrait dan Save as PDF pada dialog cetak browser.

## Laporan
Pilih periode untuk melihat total bruto, total potongan, total bersih, dan rincian slip. Ekspor CSV untuk dibuka di Excel atau gunakan Cetak untuk menyimpan laporan sebagai PDF.

## Batasan perhitungan
Aplikasi menjumlahkan komponen sesuai nominal yang diberikan Admin. Aplikasi belum menentukan formula tarif PPh21, THT, BPJS, maupun ketentuan perhitungan lain. Pastikan nominal mengikuti kebijakan perusahaan dan ketentuan yang berlaku sebelum memfinalisasi slip.
