<?php
include 'config/database.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Keuangan Pribadi</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <aside class="sidebar">
        <h2>KeuanganKu</h2>

        <a href="index.php" class="active">Dashboard</a>
        <a href="pages/kategori.php">Kategori</a>
        <a href="pages/transaksi.php">Transaksi</a>
        <a href="pages/laporan.php">Laporan</a>
    </aside>

    <main class="content">
        <div class="header">
            <h1>Dashboard</h1>
            <p>Ringkasan keuangan pribadi kamu.</p>
        </div>

        <div class="card">
            <h3>Selamat datang di Sistem Manajemen Keuangan Pribadi</h3>
            <p style="margin-top: 10px;">
                Aplikasi ini digunakan untuk mencatat pemasukan, pengeluaran, dan melihat laporan keuangan pribadi.
            </p>
        </div>
    </main>
</div>

</body>
</html>