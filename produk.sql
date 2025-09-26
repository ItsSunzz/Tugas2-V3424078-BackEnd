CREATE DATABASE produk_db;
USE produk_db;

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100),
    password VARCHAR(100),
    kategori VARCHAR(50),
    fitur TEXT,
    status VARCHAR(20),
    deskripsi TEXT
);
