-- Database: sipsoe_db
-- Sistem Informasi Prasarana dan Sarana Satoe

CREATE DATABASE IF NOT EXISTS sipsoe_db;
USE sipsoe_db;

-- Tabel User (Admin, Petugas, Siswa)
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    no_telepon VARCHAR(15),
    role ENUM('admin', 'petugas', 'siswa') NOT NULL,
    kelas VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Kategori Sarana Prasarana
CREATE TABLE kategori_sarpras (
    kategori_id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Lokasi
CREATE TABLE lokasi (
    lokasi_id INT PRIMARY KEY AUTO_INCREMENT,
    nama_lokasi VARCHAR(100) NOT NULL,
    gedung VARCHAR(50),
    lantai VARCHAR(20),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Sarana Prasarana
CREATE TABLE sarana_prasarana (
    sarpras_id INT PRIMARY KEY AUTO_INCREMENT,
    kode_sarpras VARCHAR(50) UNIQUE NOT NULL,
    nama_sarpras VARCHAR(100) NOT NULL,
    kategori_id INT,
    lokasi_id INT,
    kondisi ENUM('baik', 'rusak_ringan', 'rusak_berat', 'tidak_berfungsi') DEFAULT 'baik',
    jumlah INT DEFAULT 1,
    tanggal_pengadaan DATE,
    keterangan TEXT,
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori_sarpras(kategori_id),
    FOREIGN KEY (lokasi_id) REFERENCES lokasi(lokasi_id)
);

-- Tabel Laporan Kerusakan
CREATE TABLE laporan_kerusakan (
    laporan_id INT PRIMARY KEY AUTO_INCREMENT,
    sarpras_id INT NOT NULL,
    user_id INT NOT NULL,
    judul_laporan VARCHAR(150) NOT NULL,
    deskripsi_kerusakan TEXT NOT NULL,
    tingkat_kerusakan ENUM('ringan', 'sedang', 'berat') NOT NULL,
    foto_kerusakan VARCHAR(255),
    status ENUM('pending', 'diproses', 'selesai', 'ditolak') DEFAULT 'pending',
    tanggal_laporan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_ditangani TIMESTAMP NULL,
    catatan_petugas TEXT,
    petugas_id INT,
    FOREIGN KEY (sarpras_id) REFERENCES sarana_prasarana(sarpras_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (petugas_id) REFERENCES users(user_id)
);

-- Tabel Riwayat Perawatan
CREATE TABLE riwayat_perawatan (
    perawatan_id INT PRIMARY KEY AUTO_INCREMENT,
    sarpras_id INT NOT NULL,
    laporan_id INT,
    jenis_perawatan ENUM('perbaikan', 'pemeliharaan', 'penggantian') NOT NULL,
    deskripsi_perawatan TEXT NOT NULL,
    biaya DECIMAL(12,2),
    tanggal_perawatan DATE NOT NULL,
    petugas_id INT,
    status ENUM('selesai', 'dalam_proses') DEFAULT 'dalam_proses',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sarpras_id) REFERENCES sarana_prasarana(sarpras_id),
    FOREIGN KEY (laporan_id) REFERENCES laporan_kerusakan(laporan_id),
    FOREIGN KEY (petugas_id) REFERENCES users(user_id)
);

-- Tabel Notifikasi
CREATE TABLE notifikasi (
    notifikasi_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    judul VARCHAR(100) NOT NULL,
    pesan TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Insert Data Sample
-- Kategori
INSERT INTO kategori_sarpras (nama_kategori, deskripsi) VALUES
('Ruang Kelas', 'Ruang belajar siswa'),
('Laboratorium', 'Lab komputer, fisika, kimia, dll'),
('Perpustakaan', 'Ruang baca dan koleksi buku'),
('Kamar Mandi', 'Fasilitas sanitasi'),
('Kantin', 'Area makan siswa'),
('Lapangan', 'Fasilitas olahraga'),
('Furniture', 'Meja, kursi, lemari');

-- Lokasi
INSERT INTO lokasi (nama_lokasi, gedung, lantai) VALUES
('Kelas 10A', 'Gedung A', 'Lantai 1'),
('Kelas 11B', 'Gedung A', 'Lantai 2'),
('Lab Komputer', 'Gedung B', 'Lantai 1'),
('Perpustakaan', 'Gedung C', 'Lantai 1'),
('Kamar Mandi Putra Lt.1', 'Gedung A', 'Lantai 1'),
('Kamar Mandi Putri Lt.2', 'Gedung A', 'Lantai 2');

-- User Admin (password: admin123)
INSERT INTO users (username, password, nama_lengkap, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@sipsoe.sch.id', 'admin'),
('petugas1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Budi Santoso', 'budi@sipsoe.sch.id', 'petugas'),
('siswa1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ani Wijaya', 'ani@student.sch.id', 'siswa');