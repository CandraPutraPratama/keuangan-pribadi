# Sistem Manajemen Keuangan Pribadi

Sistem Manajemen Keuangan Pribadi adalah aplikasi web sederhana yang digunakan untuk mencatat pemasukan, pengeluaran, kategori transaksi, serta menampilkan ringkasan dan laporan keuangan bulanan.

Aplikasi ini dibuat sebagai project portofolio menggunakan PHP Native dan PostgreSQL.

## Fitur

- Dashboard ringkasan keuangan
- Total pemasukan
- Total pengeluaran
- Saldo akhir
- CRUD kategori
- CRUD transaksi
- Filter transaksi berdasarkan:
  - Keterangan
  - Tipe transaksi
  - Tanggal awal
  - Tanggal akhir
- Laporan bulanan
- Tampilan responsive

## Teknologi yang Digunakan

- PHP Native
- PostgreSQL
- HTML
- CSS
- Laragon
- pgAdmin 4

## Struktur Folder

```txt
keuangan-pribadi/
├── assets/
│   └── style.css
├── config/
│   └── database.php
├── pages/
│   ├── kategori.php
│   ├── tambah_kategori.php
│   ├── edit_kategori.php
│   ├── hapus_kategori.php
│   ├── transaksi.php
│   ├── tambah_transaksi.php
│   ├── edit_transaksi.php
│   ├── hapus_transaksi.php
│   └── laporan.php
├── index.php
└── README.md
```

## Database

keuangan_pribadi

# Tabel kategori

CREATE TABLE kategori (
id SERIAL PRIMARY KEY,
nama_kategori VARCHAR(100) NOT NULL,
tipe VARCHAR(20) NOT NULL CHECK (tipe IN ('pemasukan', 'pengeluaran'))
);

## tabel transaksi

CREATE TABLE transaksi (
id SERIAL PRIMARY KEY,
kategori_id INT NOT NULL,
tanggal DATE NOT NULL,
tipe VARCHAR(20) NOT NULL CHECK (tipe IN ('pemasukan', 'pengeluaran')),
jumlah NUMERIC(12, 2) NOT NULL,
keterangan TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE CASCADE
);

## Data Kategori Awal

INSERT INTO kategori (nama_kategori, tipe) VALUES
('Gaji', 'pemasukan'),
('Bonus', 'pemasukan'),
('Hadiah', 'pemasukan'),
('Makan', 'pengeluaran'),
('Transport', 'pengeluaran'),
('Belanja', 'pengeluaran'),
('Hiburan', 'pengeluaran'),
('Tagihan', 'pengeluaran');

## Cara Menjalankan Project

1. Clone repositiry ini
2. Pindahkan folder project ke dalam folder laragon
   C:\laragon\www\keuangan-pribadi
3. Buat database baru di PostgreSQL dengan nama:
   CREATE DATABASE keuangan_pribadi;
4. Jalankan query pembuatan tabel pada bagian Database.
5. Atur koneksi database di file:
   config/database.php
   Sesuaikan bagian berikut dengan konfigurasi PostgreSQL kamu
   $host = "localhost";
   $port = "5432";
   $dbname = "keuangan_pribadi";
   $user = "postgres";
   $password = "password_kamu";
6. Jalankan laragon
7. Buka project di browser
   http://localhost/keuangan-pribadi
