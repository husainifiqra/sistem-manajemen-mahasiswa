-- Buat database
CREATE DATABASE IF NOT EXISTS uts_php;
USE uts_php;

-- Buat tabel jurusan
CREATE TABLE IF NOT EXISTS jurusan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Buat tabel mahasiswa
CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jurusan_id INT NOT NULL,
    umur INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (jurusan_id) REFERENCES jurusan(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert data contoh jurusan
INSERT INTO jurusan (nama) VALUES 
('Teknik Informatika'),
('Sistem Informasi'),
('Teknik Komputer'),
('Manajemen Informatika');

-- Insert data contoh mahasiswa
INSERT INTO mahasiswa (nama, jurusan_id, umur) VALUES
('Andi Wijaya', 1, 20),
('Budi Santoso', 2, 21),
('Citra Lestari', 1, 19),
('Dewi Anggraini', 3, 22);
