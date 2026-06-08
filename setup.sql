-- Database untuk Coffee Shop Stock Prediction System
-- Run script ini di phpMyAdmin atau MySQL command line

CREATE DATABASE IF NOT EXISTS coffee_stock;
USE coffee_stock;

-- Table Users
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table Barang (Items)
CREATE TABLE IF NOT EXISTS barang (
    barang_id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    satuan VARCHAR(20),
    stok_sekarang INT DEFAULT 0,
    stok_minimum INT DEFAULT 10,
    harga_jual DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table Transaksi Keluar (Sales/Usage)
CREATE TABLE IF NOT EXISTS transaksi_keluar (
    transaksi_id INT AUTO_INCREMENT PRIMARY KEY,
    barang_id INT NOT NULL,
    jumlah_keluar INT NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    keterangan TEXT,
    FOREIGN KEY (barang_id) REFERENCES barang(barang_id),
    KEY idx_barang (barang_id),
    KEY idx_tanggal (tanggal)
) ENGINE=InnoDB;

-- Table Transaksi Masuk (Restocking)
CREATE TABLE IF NOT EXISTS transaksi_masuk (
    transaksi_id INT AUTO_INCREMENT PRIMARY KEY,
    barang_id INT NOT NULL,
    jumlah_masuk INT NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    no_invoice VARCHAR(50),
    keterangan TEXT,
    FOREIGN KEY (barang_id) REFERENCES barang(barang_id),
    KEY idx_barang (barang_id),
    KEY idx_tanggal (tanggal)
) ENGINE=InnoDB;

-- Insert Sample User (Default Credentials)
-- Username: admin, Password: admin123
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@coffeeshop.com', '$2b$12$eGA1yMOAAe2JgkLwflr9leXt4SMoqWGZBtIIcr9CYj/DNQSwzDFnO', 'admin'),
('staff1', 'staff@coffeeshop.com', '$2b$12$YidDl96kZfJeKRBE6sS/WuDFa2aF5jyMu334sUhLeiLOQwQiapdNm', 'staff');

-- Insert Sample Data Barang
INSERT INTO barang (nama_barang, kategori, satuan, stok_sekarang, stok_minimum, harga_jual) VALUES
('Biji Kopi Arabica', 'Kopi', 'kg', 50, 10, 75000),
('Biji Kopi Robusta', 'Kopi', 'kg', 30, 10, 50000),
('Susu Full Cream', 'Bahan', 'liter', 25, 5, 35000),
('Gula Pasir', 'Bahan', 'kg', 40, 10, 12000),
('Coklat Bubuk', 'Bahan', 'kg', 15, 5, 45000),
('Vanilla Extract', 'Bahan', 'ml', 500, 100, 85000),
('Gelas Plastik 240ml', 'Packaging', 'pack', 200, 50, 15000),
('Sedotan Plastik', 'Packaging', 'pack', 300, 100, 8000),
('Sirup Karamel', 'Topping', 'liter', 20, 5, 55000),
('Whipped Cream', 'Bahan', 'kaleng', 30, 10, 45000);

-- Insert Sample Transactions (untuk simulasi)
-- Transaksi keluar (penjualan)
INSERT INTO transaksi_keluar (barang_id, jumlah_keluar, tanggal, keterangan) VALUES
(1, 2, DATE_SUB(NOW(), INTERVAL 7 DAY), 'Penjualan hari pertama'),
(1, 3, DATE_SUB(NOW(), INTERVAL 6 DAY), 'Penjualan'),
(1, 2, DATE_SUB(NOW(), INTERVAL 5 DAY), 'Penjualan'),
(1, 4, DATE_SUB(NOW(), INTERVAL 4 DAY), 'Penjualan'),
(1, 3, DATE_SUB(NOW(), INTERVAL 3 DAY), 'Penjualan'),
(1, 2, DATE_SUB(NOW(), INTERVAL 2 DAY), 'Penjualan'),
(1, 3, DATE_SUB(NOW(), INTERVAL 1 DAY), 'Penjualan'),
(1, 2, NOW(), 'Penjualan hari ini'),

(2, 1, DATE_SUB(NOW(), INTERVAL 7 DAY), 'Penjualan'),
(2, 2, DATE_SUB(NOW(), INTERVAL 6 DAY), 'Penjualan'),
(2, 1, DATE_SUB(NOW(), INTERVAL 5 DAY), 'Penjualan'),
(2, 2, DATE_SUB(NOW(), INTERVAL 4 DAY), 'Penjualan'),
(2, 1, DATE_SUB(NOW(), INTERVAL 3 DAY), 'Penjualan'),

(3, 5, DATE_SUB(NOW(), INTERVAL 7 DAY), 'Penjualan'),
(3, 4, DATE_SUB(NOW(), INTERVAL 6 DAY), 'Penjualan'),
(3, 5, DATE_SUB(NOW(), INTERVAL 5 DAY), 'Penjualan'),
(3, 6, DATE_SUB(NOW(), INTERVAL 4 DAY), 'Penjualan'),
(3, 5, DATE_SUB(NOW(), INTERVAL 3 DAY), 'Penjualan'),
(3, 4, DATE_SUB(NOW(), INTERVAL 2 DAY), 'Penjualan'),
(3, 5, DATE_SUB(NOW(), INTERVAL 1 DAY), 'Penjualan');

-- Create Index untuk performa
CREATE INDEX idx_barang_stok ON barang(stok_sekarang);
CREATE INDEX idx_transaksi_barang_tanggal ON transaksi_keluar(barang_id, tanggal);
