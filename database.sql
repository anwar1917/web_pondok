-- Database SIA Pondok Pesantren Nahdhatul Arifin
CREATE DATABASE IF NOT EXISTS sia_pesantren CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sia_pesantren;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE asrama (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(80) NOT NULL,
  jenis ENUM('Putra','Putri') NOT NULL DEFAULT 'Putri',
  ketua VARCHAR(100) NOT NULL DEFAULT '',
  kapasitas INT NOT NULL DEFAULT 30
) ENGINE=InnoDB;

-- c1..c5 = nilai kriteria SAW (skala 1-5)
CREATE TABLE santri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  asrama_id INT NOT NULL,
  c1 TINYINT NOT NULL DEFAULT 3,
  c2 TINYINT NOT NULL DEFAULT 3,
  c3 TINYINT NOT NULL DEFAULT 1,
  c4 TINYINT NOT NULL DEFAULT 1,
  c5 TINYINT NOT NULL DEFAULT 3,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (nama),
  FOREIGN KEY (asrama_id) REFERENCES asrama(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE jenis_pembayaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  periode ENUM('bulanan','tahunan') NOT NULL,
  nominal INT NOT NULL,
  urutan INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- periode: bulanan = 'YYYY-MM', tahunan = tahun pelajaran 'YYYY/YYYY'
CREATE TABLE pembayaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_struk VARCHAR(20) UNIQUE,
  santri_id INT NOT NULL,
  jenis_id INT NOT NULL,
  periode VARCHAR(9) NOT NULL,
  jumlah INT NOT NULL,
  tanggal DATE NOT NULL,
  INDEX (santri_id, jenis_id, periode),
  FOREIGN KEY (santri_id) REFERENCES santri(id) ON DELETE RESTRICT,
  FOREIGN KEY (jenis_id) REFERENCES jenis_pembayaran(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE kriteria_saw (
  kode CHAR(2) PRIMARY KEY,
  nama VARCHAR(80) NOT NULL,
  atribut ENUM('benefit','cost') NOT NULL,
  bobot INT NOT NULL
) ENGINE=InnoDB;

INSERT INTO asrama (nama,jenis,ketua,kapasitas) VALUES
('Al Inaroh','Putri','Syerli Amelia Putri',30),
('Fatimah','Putri','Lulu Mamluatun Nikmah',30),
('Marwah','Putri','Eva Nurul Azizah',30),
('Sofa','Putri','Siti Munfarida',30),
('Al Khadijah','Putri','Emilia Maghfiroh',30),
('Hagia Shopia','Putri','Salsabila Agustin',30),
('Aisyah','Putri','Aprilia Dwi Kurniawati',30);

-- Rincian biaya santri putri baru TP 2026/2027
INSERT INTO jenis_pembayaran (nama,periode,nominal,urutan) VALUES
('Pendaftaran','tahunan',200000,1),
('Sumbangan Wajib Pondok (SWP)','tahunan',200000,2),
('Seragam + Jilbab Yayasan','tahunan',155000,3),
('Haul','tahunan',100000,4),
('Almari','tahunan',100000,5),
('Sarana Prasarana','tahunan',100000,6),
('Administrasi Madrasah Diniyah','tahunan',180000,7),
('Jariyah','bulanan',50000,8),
('Dana Kesehatan','tahunan',60000,9),
('Telfon','tahunan',60000,10),
('Setrika','tahunan',60000,11),
('Kos Makan','bulanan',250000,12),
('Pembayaran Semester 1','tahunan',50000,13),
('Pembayaran Semester 2','tahunan',50000,14);

INSERT INTO kriteria_saw (kode,nama,atribut,bobot) VALUES
('C1','Penghasilan Orang Tua','cost',30),
('C2','Jumlah Tanggungan Keluarga','benefit',20),
('C3','Status Orang Tua','benefit',20),
('C4','Riwayat Tunggakan','cost',15),
('C5','Prestasi dan Kedisiplinan','benefit',15);
-- Akun admin dibuat otomatis saat pertama membuka login.php (admin / admin123)
