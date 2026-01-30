<?php
include "config/koneksi.php";

// Truncate tables to reset
mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS = 0;");
mysqli_query($koneksi, "TRUNCATE TABLE detail_pinjam;");
mysqli_query($koneksi, "TRUNCATE TABLE peminjaman;");
mysqli_query($koneksi, "TRUNCATE TABLE barang;");
mysqli_query($koneksi, "TRUNCATE TABLE ruang;");
mysqli_query($koneksi, "TRUNCATE TABLE ketegori;");
mysqli_query($koneksi, "TRUNCATE TABLE petugas;");
mysqli_query($koneksi, "TRUNCATE TABLE level;");
mysqli_query($koneksi, "TRUNCATE TABLE peminjam;");
mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS = 1;");

// Insert sample data

// Insert level
mysqli_query($koneksi, "INSERT INTO level (nama_level) VALUES ('Admin'), ('Petugas'), ('Peminjam')");

// Insert petugas
mysqli_query($koneksi, "INSERT INTO petugas (username, password, nama_petugas, id_level) VALUES ('admin', 'admin', 'Administrator', 1), ('petugas1', 'pass', 'Petugas Satu', 2)");

// Insert ketegori
mysqli_query($koneksi, "INSERT INTO ketegori (nama_kategori, kode_kategori, keterangan) VALUES ('Elektronik', 'ELE', 'Barang elektronik'), ('Furniture', 'FUR', 'Barang furniture')");

// Insert ruang
mysqli_query($koneksi, "INSERT INTO ruang (nama_ruang, kode_ruang, keterangan) VALUES ('Lab RPL', 'L001', 'Laboratorium RPL'), ('Gudang', 'G001', 'Gudang utama')");

// Insert barang
mysqli_query($koneksi, "INSERT INTO barang (nama, kondisi, keterangan, jumlah, id_kategori, id_ruang, kode_barang, id_petugas) VALUES
('Laptop', 'Baik', 'Laptop untuk programming', 10, 1, 1, 1001, 1),
('Meja', 'Baik', 'Meja kerja', 5, 2, 2, 2001, 1),
('Proyektor', 'Rusak', 'Proyektor LCD', 2, 1, 1, 1002, 2)");

echo "Sample data inserted successfully.";
?>
