-- Database: warkop_raja_a
DROP DATABASE IF EXISTS warkop_raja;
CREATE DATABASE warkop_raja;
USE warkop_raja;

-- Table: pegawai
CREATE TABLE pegawai (
  id_pegawai INT AUTO_INCREMENT PRIMARY KEY,
  nama_pegawai VARCHAR(100),
  jabatan VARCHAR(50),
  no_hp VARCHAR(15),
  alamat TEXT,
  tanggal_masuk DATE
);

-- Table: pelanggan
CREATE TABLE pelanggan (
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama_pelanggan VARCHAR(100),
  no_hp VARCHAR(15),
  tipe_pelanggan ENUM('Reguler','Member') DEFAULT 'Reguler',
  poin INT DEFAULT 0
);

-- Table: akun_user (login system)
CREATE TABLE akun_user (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255),
  role ENUM('Admin','Kasir','Pegawai','User') DEFAULT 'Pegawai',
  id_pegawai INT NULL,
  id_pelanggan INT NULL,
  FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai),
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
);

-- Table: kategori_menu
CREATE TABLE kategori_menu (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(50)
);

-- Table: menu
CREATE TABLE menu (
  id_menu INT AUTO_INCREMENT PRIMARY KEY,
  nama_menu VARCHAR(100),
  id_kategori INT,
  harga DECIMAL(10,2),
  stok INT,
  status_menu ENUM('Tersedia','Habis') DEFAULT 'Tersedia',
  gambar_menu VARCHAR(255) NULL,
  FOREIGN KEY (id_kategori) REFERENCES kategori_menu(id_kategori)
);

-- Table: pesanan
CREATE TABLE pesanan (
  id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan INT,
  id_pegawai INT,
  tanggal_pesan DATETIME DEFAULT CURRENT_TIMESTAMP,
  total_harga DECIMAL(10,2),
  status_pesanan ENUM('Proses','Selesai','Batal') DEFAULT 'Proses',
  metode_bayar ENUM('Tunai','QRIS','Transfer') DEFAULT 'Tunai',
  catatan TEXT NULL,
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
  FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai)
);

-- Table: detail_pesanan
CREATE TABLE detail_pesanan (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  id_pesanan INT,
  id_menu INT,
  jumlah INT,
  harga_satuan DECIMAL(10,2),
  subtotal DECIMAL(10,2),
  FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan),
  FOREIGN KEY (id_menu) REFERENCES menu(id_menu)
);

-- Table: bahan_baku
CREATE TABLE bahan_baku (
  id_bahan INT AUTO_INCREMENT PRIMARY KEY,
  nama_bahan VARCHAR(100),
  stok_bahan INT,
  satuan VARCHAR(20),
  tanggal_update DATE,
  id_menu INT NULL,
  FOREIGN KEY (id_menu) REFERENCES menu(id_menu)
);

-- Table: pengeluaran
CREATE TABLE pengeluaran (
  id_pengeluaran INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE,
  keterangan VARCHAR(150),
  jumlah DECIMAL(10,2),
  jenis_pengeluaran ENUM('Operasional','Bahan Baku','Lainnya') DEFAULT 'Operasional',
  id_pegawai INT,
  FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai)
);

-- Sample Data
INSERT INTO kategori_menu (nama_kategori) VALUES 
('Minuman'), 
('Makanan'), 
('Snack');

INSERT INTO menu (nama_menu, id_kategori, harga, stok, status_menu, gambar_menu) VALUES 
('Kopi Hitam', 1, 10000, 20, 'Tersedia', 'kopi_hitam.jpg'),
('Es Teh Manis', 1, 8000, 30, 'Tersedia', 'es_teh.jpg'),
('Nasi Goreng', 2, 20000, 15, 'Tersedia', 'nasi_goreng.jpg'),
('Roti Bakar', 3, 12000, 10, 'Tersedia', 'roti_bakar.jpg');

INSERT INTO pegawai (nama_pegawai, jabatan, no_hp, alamat, tanggal_masuk) VALUES
('Raja A', 'Pemilik', '081234567890', 'Jl. Warkop Raya No.1', '2023-01-01'),
('Dika', 'Kasir', '081298765432', 'Jl. Mawar No.2', '2023-02-10');

INSERT INTO pelanggan (nama_pelanggan, no_hp, tipe_pelanggan) VALUES
('Andi', '0811111111', 'Member'),
('Budi', '0822222222', 'Reguler');

INSERT INTO akun_user (username, password, role, id_pegawai, id_pelanggan) VALUES
('raja_admin', 'admin123', 'Admin', 1, NULL),
('dika_kasir', 'kasir123', 'Kasir', 2, NULL),
('andi_user', 'user123', 'User', NULL, 1),
('budi_user', 'user123', 'User', NULL, 2);
