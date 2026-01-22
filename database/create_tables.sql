-- Membuat database jika belum ada
CREATE DATABASE IF NOT EXISTS api_db_kampus;
USE api_db_kampus;

-- Schema untuk tabel jurusan
CREATE TABLE jurusan (
    id_jurusan INT AUTO_INCREMENT PRIMARY KEY,
    nama_jurusan VARCHAR(100) NOT NULL,
    kode_jurusan VARCHAR(10) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Schema untuk tabel mahasiswa
CREATE TABLE mahasiswa (
    id_mahasiswa INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    id_jurusan INT,
    tanggal_lahir DATE,
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_jurusan) REFERENCES jurusan(id_jurusan) ON DELETE SET NULL
);

-- Menambahkan index untuk kolom yang sering digunakan dalam pencarian
CREATE INDEX idx_mahasiswa_nim ON mahasiswa(nim);
CREATE INDEX idx_mahasiswa_nama ON mahasiswa(nama_lengkap);
CREATE INDEX idx_mahasiswa_jurusan ON mahasiswa(id_jurusan);