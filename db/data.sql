CREATE DATABASE klinik_kesehatan;
USE klinik_kesehatan;

-- Tabel Pasien
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    umur INT NOT NULL,
    alamat TEXT,
    tanggal_daftar DATE DEFAULT CURRENT_DATE
);

-- Tabel Dokter
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    spesialisasi VARCHAR(100) NOT NULL,
    nomor_hp VARCHAR(20)
);

-- Tabel Obat
CREATE TABLE medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_obat VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) DEFAULT 0.00
);

-- Contoh data dummy (opsional)
INSERT INTO patients (nama, umur, alamat) VALUES 
('John Doe', 30, 'Jl. Sudirman No.1, Jakarta'),
('Jane Smith', 45, 'Jl. Thamrin No.2, Bandung');

INSERT INTO doctors (nama, spesialisasi, nomor_hp) VALUES 
('Dr. Ahmad', 'Kardiologi', '08123456789'),
('Dr. Siti', 'Pediatri', '08987654321');

INSERT INTO medicines (nama_obat, deskripsi, harga) VALUES 
('Paracetamol', 'Obat demam dan sakit kepala', 5000.00),
('Amoxicillin', 'Antibiotik untuk infeksi', 15000.00);