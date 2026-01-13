-- GameStore: struktur dan data contoh
-- Impor file ini lewat phpMyAdmin, atau jalankan: mysql -u root < database/gamestore_db.sql
-- Aman diimpor ulang: tabel dan data contoh tidak digandakan.

CREATE DATABASE IF NOT EXISTS `gamestore_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `gamestore_db`;

CREATE TABLE IF NOT EXISTS `kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_kategori` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `berita` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `tanggal_publish` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `tanggal_publish` (`tanggal_publish`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `berita_kategori` (
  `berita_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  PRIMARY KEY (`berita_id`,`kategori_id`),
  KEY `kategori_id` (`kategori_id`),
  CONSTRAINT `berita_kategori_ibfk_1` FOREIGN KEY (`berita_id`) REFERENCES `berita` (`id`) ON DELETE CASCADE,
  CONSTRAINT `berita_kategori_ibfk_2` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data contoh
INSERT IGNORE INTO `kategori` (`id`, `nama_kategori`) VALUES
(1, 'News'),
(2, 'Promo'),
(3, 'Event'),
(4, 'Review'),
(5, 'Update'),
(6, 'Tips & Tricks');

INSERT IGNORE INTO `berita` (`id`, `judul`, `isi`, `penulis`, `tanggal_publish`) VALUES
(1, 'Update 2.0 Crimson Tide Hadirkan Peta dan Mode Baru', 'Studio pengembang akhirnya merilis Update 2.0 bertajuk Crimson Tide. Pembaruan ini menambahkan peta pesisir yang luas, mode bertahan bersama empat pemain, dan sistem cuaca dinamis yang memengaruhi strategi bertarung.

Selain konten baru, keseimbangan senjata ikut disesuaikan. Senapan jarak jauh kini lebih lambat diisi ulang, sementara senjata jarak dekat mendapat peningkatan kerusakan.

Pembaruan tersedia gratis untuk semua pemain dan dapat diunduh mulai hari ini.', 'Redaksi GameStore', '2026-01-12 09:30:00'),
(2, 'Review Starfall Odyssey: Petualangan Luar Angkasa yang Memikat', 'Starfall Odyssey mengajak pemain menjelajahi galaksi sebagai kapten kapal kecil dengan awak yang penuh karakter. Dialognya hidup, dan setiap keputusan terasa punya dampak pada cerita.

Dari sisi permainan, sistem penjelajahan dan pertempuran antarkapal terasa seimbang. Sayangnya, antarmuka menu masih kurang rapi dan beberapa misi sampingan terasa berulang.

Secara keseluruhan, ini game yang layak dicoba bagi penggemar cerita petualangan. Nilai kami: 8,5 dari 10.', 'Tim Review', '2026-01-10 14:15:00'),
(3, 'Promo Tahun Baru: Diskon Hingga 50% untuk Game Indie Pilihan', 'GameStore membuka promo awal tahun dengan potongan harga hingga 50% untuk puluhan game indie. Daftar lengkapnya mencakup genre puzzle, platformer, hingga simulasi bertani.

Promo berlaku sampai akhir Januari dan tidak dapat digabung dengan voucher lain. Pastikan kamu memasukkan game incaran ke daftar keinginan agar tidak kehabisan.', 'Redaksi GameStore', '2026-01-07 10:00:00'),
(4, 'Turnamen Nusantara Cup 2026 Buka Pendaftaran', 'Panitia Nusantara Cup resmi membuka pendaftaran untuk turnamen game kompetitif tahun 2026. Kategori tahun ini mencakup pertandingan tim lima lawan lima dan duel satu lawan satu.

Pendaftaran dibuka sampai pertengahan Februari. Babak penyisihan dilakukan secara daring, sedangkan final akan digelar langsung di Jakarta dengan total hadiah ratusan juta rupiah.', 'Tim Event', '2026-01-04 16:45:00'),
(5, '5 Tips Menaklukkan Boss Pertama di Dungeon Hollow', 'Boss pertama di Dungeon Hollow sering jadi batu sandungan pemain baru. Berikut lima tips yang bisa membantu.

1. Pelajari pola serangannya dulu sebelum menyerang balik.
2. Bawa ramuan penyembuh minimal lima buah.
3. Manfaatkan pilar di tengah arena untuk berlindung.
4. Serang saat boss selesai melakukan serangan area.
5. Jangan serakah, satu atau dua pukulan per kesempatan sudah cukup.', 'Tim Review', '2025-12-28 11:20:00'),
(6, 'Kapan Waktu Terbaik Membeli Game? Ini Pola Diskonnya', 'Banyak pemain bertanya kapan waktu terbaik membeli game agar dapat harga murah. Dari pengamatan kami, diskon besar biasanya muncul di akhir tahun, pertengahan tahun, dan saat perayaan hari jadi sebuah platform.

Tips sederhananya: masukkan game ke daftar keinginan dan tunggu notifikasi diskon. Game lama biasanya turun harga lebih dalam beberapa bulan setelah rilis.', 'Redaksi GameStore', '2025-12-22 08:50:00'),
(7, 'Patch 1.4 Perbaiki Masalah Performa di Perangkat Menengah', 'Pengembang merilis Patch 1.4 untuk memperbaiki penurunan frame rate yang dikeluhkan pemain di perangkat kelas menengah. Optimasi dilakukan pada pencahayaan dan efek partikel.

Selain performa, patch ini juga menambal beberapa bug pada mode kooperatif dan memperbaiki masalah sinkronisasi data penyimpanan.', 'Redaksi GameStore', '2025-12-18 19:05:00'),
(8, 'Komunitas Pixel Fest Gelar Pameran Game Lokal', 'Pixel Fest kembali hadir dengan pameran karya pengembang game lokal. Lebih dari 30 studio kecil akan memamerkan prototipe mereka, lengkap dengan sesi tanya jawab bersama pembuatnya.

Acara terbuka untuk umum dan gratis. Pengunjung juga bisa ikut lokakarya singkat tentang dasar pembuatan game.', 'Tim Event', '2025-12-12 13:30:00');

INSERT IGNORE INTO `berita_kategori` (`berita_id`, `kategori_id`) VALUES
(1, 5),
(1, 1),
(2, 4),
(3, 2),
(4, 3),
(4, 1),
(5, 6),
(6, 6),
(6, 2),
(7, 5),
(8, 3),
(8, 1);

-- Akun admin awal. Username: admin, password: admin123 (ganti segera, lihat README).
INSERT IGNORE INTO `admin` (`id`, `username`, `nama`, `password_hash`) VALUES
(1, 'admin', 'Administrator', '$2y$10$8Xg3fnqS/SdCK8Qswt.UduWxIhM/Sai9fQIoqCiKdtMCLi2SBNjhu');