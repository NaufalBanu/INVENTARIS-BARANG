-- Hapus database lama jika ada
DROP DATABASE IF EXISTS db_inventaris;

-- Buat database baru
CREATE DATABASE db_inventaris;
USE db_inventaris;

-- Buat tabel users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'staf') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Buat tabel barang
CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(20) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    jumlah INT NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    kondisi ENUM('baik', 'rusak', 'hilang') NOT NULL,
    tanggal_masuk DATE NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Buat tabel log_aktivitas
CREATE TABLE log_aktivitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    aktivitas VARCHAR(255) NOT NULL,
    tabel_terkait VARCHAR(50),
    id_terkait INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert user admin dengan password plain text
INSERT INTO users (username, password, nama_lengkap, role) 
VALUES ('admin', 'admin123', 'Administrator', 'admin');

-- Insert sample data barang
INSERT INTO barang (kode_barang, nama_barang, jumlah, lokasi, kondisi, tanggal_masuk, created_by) VALUES
('B001', 'Laptop Dell XPS', 5, 'Gudang A', 'baik', '2023-01-15', 1),
('B002', 'Printer Epson L3150', 3, 'Gudang B', 'baik', '2023-02-20', 1),
('B003', 'Monitor LG 24inch', 2, 'Gudang A', 'rusak', '2023-03-10', 1),
('B004', 'Keyboard Mechanical', 10, 'Gudang C', 'baik', '2023-04-05', 1),
('B005', 'Mouse Wireless', 8, 'Gudang B', 'hilang', '2023-05-12', 1);