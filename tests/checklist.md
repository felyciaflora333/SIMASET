# Checklist Black Box — SIMASET
Status awal semua skenario: BELUM DIUJI. Isi hasil aktual dan simpan bukti screenshot ketika dijalankan.

| No | Modul | Skenario | Hasil yang diharapkan | Hasil aktual / status |
|---|---|---|---|---|
| 1 | Pengguna | Tambah Wawan, Wawan@ipwija.ac.id | Tersimpan, kembali ke dashboard, SweetAlert sukses | Belum diuji |
| 2 | Pengguna | Nama kosong | Tidak tersimpan dan ada pesan validasi | Belum diuji |
| 3 | Pengguna | Email Wawan@ipwija | Ditolak | Belum diuji |
| 4 | Pengguna | Email duplikat | Ditolak dengan pesan yang jelas | Belum diuji |
| 5 | Produk | Tambah Macbook Pro 1 TB, harga 10000000, stok 5 | Tersimpan dan SweetAlert sukses | Belum diuji |
| 6 | Produk | Harga bukan angka | Tidak tersimpan | Belum diuji |
| 7 | Read | Buka index.php | Kedua tabel muncul | Belum diuji |
| 8 | Read | Tabel kosong | Pesan Tidak ada data | Belum diuji |
| 9 | UI | Perkecil jendela browser | Tombol dapat digunakan, tabel dapat digulir | Belum diuji |
| 10 | Pengguna | Edit nama menjadi Budi Santoso | Data berubah dan SweetAlert sukses | Belum diuji |
| 11 | Produk | Edit stok menjadi -1 | Ditolak; stok lama tetap | Belum diuji |
| 12 | Produk | Edit harga dan stok yang valid | Data berubah dan SweetAlert sukses | Belum diuji |
| 13 | Umum | Edit lalu klik Batal | Kembali tanpa mengubah data | Belum diuji |
| 14 | Umum | Klik Hapus lalu Batal | Data tidak terhapus | Belum diuji |
| 15 | Pengguna | Klik Hapus lalu Ya, Hapus! | Data terhapus dan SweetAlert sukses | Belum diuji |
| 16 | Produk | Klik Hapus lalu Ya, Hapus! | Data terhapus dan SweetAlert sukses | Belum diuji |
| 17 | Keamanan | Nama berisi string ' OR '1'='1 -- | Diproses sebagai literal; tabel tetap utuh | Belum diuji |
| 18 | Keamanan | Akses delete.php langsung | Redirect dengan pesan error | Belum diuji |
| 19 | Keamanan | Akses update_pengguna.php?id=99999 | Error data tidak ditemukan | Belum diuji |
| 20 | Kinerja | Cek log query CRUD | Setiap query < 1000 ms | Belum diuji |
