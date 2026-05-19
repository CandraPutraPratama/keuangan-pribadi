<?php
include 'config/database.php';

$query_pemasukan = "SELECT COALESCE(SUM(jumlah), 0) AS total FROM transaksi WHERE tipe = 'pemasukan'";
$result_pemasukan = pg_query($conn, $query_pemasukan);
$total_pemasukan = pg_fetch_assoc($result_pemasukan)['total'];

$query_pengeluaran = "SELECT COALESCE(SUM(jumlah), 0) AS total FROM transaksi WHERE tipe = 'pengeluaran'";
$result_pengeluaran = pg_query($conn, $query_pengeluaran);
$total_pengeluaran = pg_fetch_assoc($result_pengeluaran)['total'];

$saldo = $total_pemasukan - $total_pengeluaran;

$query_terbaru = "
    SELECT 
        transaksi.tanggal,
        transaksi.tipe,
        transaksi.jumlah,
        transaksi.keterangan,
        kategori.nama_kategori
    FROM transaksi
    JOIN kategori ON transaksi.kategori_id = kategori.id
    ORDER BY transaksi.tanggal DESC, transaksi.id DESC
    LIMIT 5
";

$result_terbaru = pg_query($conn, $query_terbaru);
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

        <div class="summary-grid">
            <div class="summary-card income-card">
                <h3>Total Pemasukan</h3>
                <p>Rp <?= number_format($total_pemasukan, 0, ',', '.'); ?></p>
            </div>

            <div class="summary-card expense-card">
                <h3>Total Pengeluaran</h3>
                <p>Rp <?= number_format($total_pengeluaran, 0, ',', '.'); ?></p>
            </div>

            <div class="summary-card balance-card">
                <h3>Saldo Akhir</h3>
                <p>Rp <?= number_format($saldo, 0, ',', '.'); ?></p>
            </div>
        </div>

        <div class="card">
            <h3>Transaksi Terbaru</h3>

            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = pg_fetch_assoc($result_terbaru)) : ?>
                    <tr>
                        <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                        <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                        <td>
                            <span class="badge <?= $row['tipe'] == 'pemasukan' ? 'badge-income' : 'badge-expense'; ?>">
                                <?= ucfirst($row['tipe']); ?>
                            </span>
                        </td>
                        <td>
                            <?= $row['tipe'] == 'pemasukan' ? '+' : '-'; ?>
                            Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?>
                        </td>
                        <td><?= htmlspecialchars($row['keterangan']); ?></td>
                    </tr>
                    <?php endwhile; ?>

                    <?php if (pg_num_rows($result_terbaru) == 0) : ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">Belum ada transaksi.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>