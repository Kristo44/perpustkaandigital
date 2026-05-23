-- perpustakaan.sql
-- Skrip ini membuat database `perpustakaan`, tabel `books` dan `borrowings`,
-- serta menambahkan beberapa data contoh untuk `books`.
-- CATATAN: Jangan membuat tabel `users` di sini — FK `borrowings.user_id` mengacu ke `users(id)` yang harus sudah ada di server/database ini.

CREATE DATABASE IF NOT EXISTS `perpustakaan` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `perpustakaan`;

-- Tabel buku
CREATE TABLE IF NOT EXISTS `books` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(255) NOT NULL,
  `publisher` VARCHAR(255) DEFAULT NULL,
  `year` SMALLINT(4) DEFAULT NULL,
  `stock` INT NOT NULL DEFAULT 0,
  `status` ENUM('available','borrowed') NOT NULL DEFAULT 'available',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel peminjaman
CREATE TABLE IF NOT EXISTS `borrowings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `book_id` BIGINT UNSIGNED NOT NULL,
  `borrow_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `due_date` DATETIME NOT NULL,
  `return_date` DATETIME NULL,
  `status` ENUM('dipinjam','terlambat','dikembalikan') NOT NULL DEFAULT 'dipinjam',
  `fine` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_borrowings_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_borrowings_book` FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh untuk tabel books
INSERT INTO `books` (`title`, `author`, `publisher`, `year`, `stock`, `status`, `created_at`, `updated_at`) VALUES
('Belajar Laravel 9', 'Andi Pratama', 'IndoTech Press', 2022, 5, 'available', NOW(), NOW()),
('Pemrograman PHP Modern', 'Siti Nur', 'CodePress', 2020, 3, 'available', NOW(), NOW()),
('Database MySQL untuk Pemula', 'Budi Santoso', 'DBBooks', 2019, 4, 'available', NOW(), NOW()),
('Desain Sistem Informasi', 'Rina Putri', 'Campus Pub', 2021, 2, 'available', NOW(), NOW()),
('Praktik Testing Otomatis', 'Dedi Kurniawan', 'QA Press', 2023, 6, 'available', NOW(), NOW());

-- Selesai. File ini dapat di-*import* langsung ke phpMyAdmin.
-- Peringatan: Pastikan ada tabel `users` (dengan kolom `id`) di database `perpustakaan` sebelum mengimpor,
-- atau sesuaikan referensi FK jika `users` berada di database lain (gunakan `otherdb.users`).
