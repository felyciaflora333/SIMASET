-- SIMASET, model data sesuai bab 5 SRS.
-- Tidak menghapus database atau data yang sudah ada.
CREATE DATABASE IF NOT EXISTS simaset_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE simaset_db;

CREATE TABLE IF NOT EXISTS pengguna (
    id_pengguna INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produk (
    id_produk INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    harga INT NOT NULL CHECK (harga >= 0),
    stok INT NOT NULL CHECK (stok >= 0)
) ENGINE=InnoDB;
