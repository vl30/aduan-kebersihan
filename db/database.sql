CREATE DATABASE IF NOT EXISTS aduan_kebersihan;
USE aduan_kebersihan;

CREATE TABLE users (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    nik CHAR(16) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telp VARCHAR(15) NOT NULL,
    role ENUM('warga', 'petugas') DEFAULT 'warga',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE verifikasi (
    id_verifikasi INT PRIMARY KEY AUTO_INCREMENT,
    id_laporan INT NOT NULL,
    id_petugas INT NOT NULL,
    tanggal_verifikasi DATE NOT NULL,
    catatan TEXT,
    status_verifikasi ENUM('valid', 'tidak valid') NOT NULL
);

CREATE TABLE laporan (
    id_laporan INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT NOT NULL,
    id_kategori INT NOT NULL,
    judul_laporan VARCHAR(100) NOT NULL,
    isi_laporan TEXT NOT NULL,
    foto VARCHAR(255),
    status ENUM('diproses', 'diverifikasi', 'ditolak', 'selesai') DEFAULT 'diproses',
    tanggal_lapor DATE NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

INSERT INTO users (nama, nik, username, password, telp, role) VALUES 
('Petugas Admin', '1234567890123456', 'petugas', 'password', '081234567890', 'petugas');
