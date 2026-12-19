# SIMASET — Sistem Manajemen Multi-Tabel Sederhana

Implementasi PHP Native untuk latihan praktik Ujikom Pemrogram Muda. Mengacu pada SRS (bab 3–8) dan Tugas Praktik Demonstrasi FR.IA.02.

## Instalasi di Windows (XAMPP)
1. Aktifkan Apache serta MySQL di XAMPP Control Panel.
2. Ekstrak ZIP. Pindahkan folder `simaset` ke `C:\xampp\htdocs\` (sesuaikan lokasi instalasi jika berbeda).
3. Buka http://localhost/phpmyadmin dan pilih Import. Pilih `C:\xampp\htdocs\simaset\database.sql`, lalu klik Import/Go. Skrip membuat database `simaset_db` dan dua tabel tanpa menghapus data yang ada.
4. Buka folder `C:\xampp\htdocs\simaset` di VS Code.
5. Buka http://localhost/simaset/ di browser. Data awal kosong; tambahkan data melalui formulir.
6. Konfigurasi bawaan: MySQL port 3306, user root, password kosong. Ubah config/Database.php hanya jika konfigurasi XAMPP berbeda.
7. Bootstrap 5 dan SweetAlert2 diambil dari CDN jsDelivr; koneksi internet diperlukan agar seluruh tampilan dan dialog berjalan sesuai SRS. Fallback dialog browser hanya untuk keadaan CDN gagal. Gunakan jaringan yang dapat mengakses CDN saat demonstrasi.

## Struktur
- database.sql: database dan tabel sesuai SRS; tidak ada relasi antara pengguna dan produk karena tidak ada FK dalam SRS.
- config/Database.php: koneksi PDO ke MySQL/MariaDB.
- models/Model.php: fungsi prepared statement dan pencatatan waktu query.
- models/Pengguna.php, models/Produk.php: kelas CRUD masing-masing entitas.
- includes/functions.php: validasi, sanitasi, CSRF, flash message, output escaping.
- index.php: kedua tabel dan ringkasan data.
- tambah_pengguna.php, tambah_produk.php: halaman Create.
- update_pengguna.php, update_produk.php: halaman Update.
- delete.php: endpoint POST untuk Delete.
- includes/form.php: formulir bersama.
- includes/header.php, includes/footer.php: layout.
- assets/: CSS dan JavaScript.
- tests/unit.php: tes fungsi validasi tanpa database.
- tests/checklist.md: skenario black box (isi hasil aktual setelah uji).

## Pengujian
Di XAMPP Shell atau Command Prompt, jalankan:
```bat
C:\xampp\php\php.exe C:\xampp\htdocs\simaset\tests\unit.php
```
Untuk pengujian CRUD, lakukan skenario dari tests/checklist.md. Jangan mengisi status lulus sebelum benar-benar dijalankan. Catatan waktu query (dalam ms) tercatat melalui error_log PHP dan dapat diperiksa dari log error XAMPP. Ukur setiap operasi dan pastikan kurang dari 1000 ms.

## Catatan desain dan cakupan
- SRS mendefinisikan pengguna admin sebagai aktor, tetapi tidak menetapkan tabel kredensial / fitur login. Web adalah prototipe lokal tanpa autentikasi, bukan untuk dipublikasikan di internet.
- SRS bagian 7 meminta penolakan string injeksi, sedangkan skenario rinci 8.E meminta penanganan sebagai teks literal. Implementasi mengikuti skenario rinci 8.E: input nama dapat tersimpan sebagai teks biasa jika valid dan tidak mengubah struktur query, karena semua CRUD memakai PDO prepared statement; output ditampilkan dengan escaping HTML.
- TDP menyebut Laragon. XAMPP merupakan alternatif lokal yang menyediakan PHP, MySQL/MariaDB, dan phpMyAdmin. Konfirmasi izin penggunaan XAMPP kepada asesor bila alat diwajibkan.
- Source code adalah implementasi; dokumen desain Flowchart, Activity Diagram, Class Diagram, Use Case Diagram, ERD, LRS serta laporan pengujian merupakan keluaran Ujikom lainnya. Jangan menganggap pengujian atau dokumen tersebut sudah selesai.
