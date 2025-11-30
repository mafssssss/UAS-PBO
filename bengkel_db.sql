-- Database: bengkel_db
-- Sistem Manajemen Bengkel & Service Kendaraan

CREATE DATABASE IF NOT EXISTS bengkel_db;
USE bengkel_db;

-- Tabel Pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    alamat TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Kendaraan
CREATE TABLE IF NOT EXISTS kendaraan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pelanggan_id INT NOT NULL,
    nomor_polisi VARCHAR(20) NOT NULL UNIQUE,
    merk VARCHAR(50) NOT NULL,
    model VARCHAR(50) NOT NULL,
    tahun INT NOT NULL,
    jenis ENUM('mobil', 'motor') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Mekanik
CREATE TABLE IF NOT EXISTS mekanik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    spesialisasi VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Layanan Service
CREATE TABLE IF NOT EXISTS layanan_service (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga_dasar DECIMAL(10,2) NOT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Sparepart
CREATE TABLE IF NOT EXISTS sparepart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    harga DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Order Service
CREATE TABLE IF NOT EXISTS order_service (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pelanggan_id INT NOT NULL,
    kendaraan_id INT NOT NULL,
    mekanik_id INT NOT NULL,
    tanggal DATETIME NOT NULL,
    status ENUM('menunggu', 'proses', 'selesai') DEFAULT 'menunggu',
    total_biaya DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE CASCADE,
    FOREIGN KEY (kendaraan_id) REFERENCES kendaraan(id) ON DELETE CASCADE,
    FOREIGN KEY (mekanik_id) REFERENCES mekanik(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Detail Order Service
CREATE TABLE IF NOT EXISTS detail_order_service (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    layanan_id INT NULL,
    sparepart_id INT NULL,
    qty INT NOT NULL DEFAULT 1,
    harga_satuan DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES order_service(id) ON DELETE CASCADE,
    FOREIGN KEY (layanan_id) REFERENCES layanan_service(id) ON DELETE SET NULL,
    FOREIGN KEY (sparepart_id) REFERENCES sparepart(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Pembayaran
CREATE TABLE IF NOT EXISTS pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    metode ENUM('tunai', 'transfer', 'debit', 'kredit') NOT NULL,
    jumlah_bayar DECIMAL(12,2) NOT NULL,
    tanggal_bayar DATETIME NOT NULL,
    status ENUM('lunas', 'belum') DEFAULT 'belum',
    FOREIGN KEY (order_id) REFERENCES order_service(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data Sample

-- Insert sample pelanggan
INSERT INTO pelanggan (nama, no_hp, alamat) VALUES
('Budi Santoso', '081234567890', 'Jl. Merdeka No. 123, Jakarta'),
('Siti Nurhaliza', '082345678901', 'Jl. Sudirman No. 45, Bandung'),
('Ahmad Dhani', '083456789012', 'Jl. Gatot Subroto No. 78, Surabaya');

-- Insert sample mekanik
INSERT INTO mekanik (nama, spesialisasi) VALUES
('Agus Mekanik', 'Mesin & Transmisi'),
('Tono Teknisi', 'Kelistrikan & AC'),
('Wawan Expert', 'Body & Cat');

-- Insert sample layanan
INSERT INTO layanan_service (nama_layanan, deskripsi, harga_dasar, status) VALUES
('Ganti Oli Mesin', 'Penggantian oli mesin dan filter oli', 150000, 'aktif'),
('Service Berkala', 'Service rutin sesuai kilometer kendaraan', 300000, 'aktif'),
('Tune Up Mesin', 'Pembersihan dan penyetelan mesin', 250000, 'aktif'),
('Ganti Ban', 'Penggantian ban kendaraan', 500000, 'aktif');

-- Insert sample sparepart
INSERT INTO sparepart (nama, stok, harga) VALUES
('Oli Mesin 1L Pertamina', 50, 65000),
('Filter Oli', 30, 35000),
('Busi NGK', 40, 45000),
('Ban Bridgestone 185/65 R15', 20, 800000),
('Aki GS Astra 45Ah', 15, 650000);

-- Insert sample kendaraan
INSERT INTO kendaraan (pelanggan_id, nomor_polisi, merk, model, tahun, jenis) VALUES
(1, 'B 1234 ABC', 'Toyota', 'Avanza', 2020, 'mobil'),
(1, 'B 5678 DEF', 'Honda', 'Vario 150', 2021, 'motor'),
(2, 'D 9012 GHI', 'Honda', 'Jazz', 2019, 'mobil'),
(3, 'L 3456 JKL', 'Yamaha', 'NMAX', 2022, 'motor');


