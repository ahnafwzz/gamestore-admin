# GameStore Admin Berita

Panel admin untuk mengelola berita game, dibuat dengan PHP dan MySQL. Admin bisa menulis, mengedit, mengelompokkan, dan menghapus berita lewat tampilan yang rapi, responsif, dan mendukung mode terang/gelap.

![Dashboard](screenshots/dashboard.jpg)

## Fitur

- **Login admin** dengan password yang di-hash dan perlindungan sesi.
- **Dashboard** berisi jumlah berita, kategori, penulis, berita terbaru, dan grafik berita per kategori.
- **CRUD berita**: tambah, lihat detail, edit, dan hapus (dengan dialog konfirmasi tanpa reload halaman).
- **Pencarian, filter kategori, dan paginasi** di daftar berita.
- **Kelola kategori**: tambah, ubah nama, dan hapus. Satu berita bisa punya banyak kategori.
- **Mode terang/gelap** yang tersimpan di browser.
- **Responsif**: tabel berubah jadi kartu di layar HP.

![Daftar berita (mode gelap)](screenshots/daftar-berita.jpg)

## Teknologi

PHP (mysqli), MySQL/MariaDB, HTML, CSS, dan JavaScript biasa. Tidak memakai framework maupun library eksternal.

## Persyaratan

- PHP 7.4 atau lebih baru dengan ekstensi `mysqli` dan `mbstring`
- MySQL atau MariaDB
- Cara termudah: [XAMPP](https://www.apachefriends.org), yang sudah membawa semuanya

## Cara Menjalankan

1. Salin folder proyek ini ke `htdocs` (misalnya `C:\xampp\htdocs\game_store`).
2. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Impor database:
   - lewat phpMyAdmin (`http://localhost/phpmyadmin`): tab **Import**, pilih `database/gamestore_db.sql`, atau
   - lewat terminal: `mysql -u root < database/gamestore_db.sql`
4. Buka `http://localhost/game_store/`.
5. Masuk dengan akun contoh:

   | Username | Password |
   | --- | --- |
   | `admin` | `admin123` |

> Akun contoh hanya untuk percobaan lokal. Ganti passwordnya sebelum aplikasi ini dipakai di tempat lain (caranya ada di bawah).

## Mengatur Koneksi Database

Secara bawaan aplikasi memakai `root` tanpa password, sama seperti XAMPP. Jika pengaturanmu berbeda:

1. Salin `config/koneksi.local.example.php` menjadi `config/koneksi.local.php`.
2. Isi host, user, password, dan nama database.

File `koneksi.local.php` sudah ada di `.gitignore`, jadi password tidak ikut ter-upload ke GitHub. Bisa juga memakai variabel lingkungan `DB_HOST`, `DB_USER`, `DB_PASSWORD`, dan `DB_NAME`.

## Mengganti Password Admin

Buat hash password baru:

```bash
php -r "echo password_hash('passwordBaruKamu', PASSWORD_DEFAULT);"
```

Lalu perbarui di database:

```sql
UPDATE admin SET password_hash = 'HASIL_HASH_DI_ATAS' WHERE username = 'admin';
```

## Struktur Folder

```text
game_store/
├── index.php                 # router dan kerangka halaman
├── login.php                 # halaman masuk
├── config/
│   ├── koneksi.php           # koneksi database
│   └── koneksi.local.example.php
├── includes/                 # helper, header, footer
├── view/                     # halaman: dashboard, berita, kategori
├── controller/               # proses simpan, ubah, hapus, dan keluar
├── css/style.css
├── js/script.js
├── database/gamestore_db.sql # struktur tabel dan data contoh
└── screenshots/
```

## Keamanan

- Semua query memakai *prepared statement*.
- Setiap form dan permintaan hapus dilindungi token CSRF, dan penghapusan hanya lewat POST.
- Semua keluaran di halaman di-escape untuk mencegah XSS.
- Password disimpan sebagai hash (`password_hash`), dan sesi diperbarui setiap login.

Proyek ini ditujukan untuk belajar dan percobaan lokal. Sebelum dipasang di server publik, pasang HTTPS, ganti password bawaan, dan pertimbangkan pembatasan percobaan login.

## Catatan

Berita, kategori, dan nama penulis di data contoh adalah fiksi untuk keperluan demo.

## Tentang

Dibuat oleh **Ahnaf Fawwaz Arjanta**.
