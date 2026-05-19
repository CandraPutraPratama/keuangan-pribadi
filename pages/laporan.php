<?php
include '../config/database.php';

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

$query_ringkasan = "
    SELECT 
        COALESCE(SUM(CASE WHEN tipe = 'pemasukan' THEN jumlah ELSE 0 END), 0) AS total_pemasukan,
        COALESCE(SUM(CASE WHEN tipe = 'pengeluaran' THEN jumlah ELSE 0 END), 0) AS total_pengeluaran
    FROM transaksi
    WHERE EXTRACT(MONTH FROM tanggal) = $1
    AND EXTRACT(YEAR FROM tanggal) = $2
";

$result_ringkasan = pg_query_params($conn, $query_ringkasan, array($bulan, $tahun));
$ringkasan = pg_fetch_assoc($result_ringkasan);

$total_pemasukan = $ringkasan['total_pemasukan'];
$total_pengeluaran = $ringkasan['total_pengeluaran'];
$saldo = $total_pemasukan - $total_pengeluaran;

$query_transaksi = "
    SELECT 
        transaksi.tanggal,
        transaksi.tipe,
        transaksi.jumlah,
        transaksi.keterangan,
        kategori.nama_kategori
    FROM transaksi
    JOIN kategori ON transaksi.kategori_id = kategori.id
    WHERE EXTRACT(MONTH FROM transaksi.tanggal) = $1
    AND EXTRACT(YEAR FROM transaksi.tanggal) = $2
    ORDER BY transaksi.tanggal DESC, transaksi.id DESC
";

$result_transaksi = pg_query_params($conn, $query_transaksi, array($bulan, $tahun));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <aside class="sidebar">
        <h2>KeuanganKu</h2>

        <a href="../index.php">Dashboard</a>
        <a href="kategori.php">Kategori</a>
        <a href="transaksi.php">Transaksi</a>
        <a href="laporan.php" class="active">Laporan</a>
    </aside>

    <main class="content">
        <div class="header">
            <h1>Laporan Bulanan</h1>
            <p>Lihat ringkasan pemasukan dan pengeluaran berdasarkan bulan.</p>
        </div>

        <div class="card">
            <form method="GET" class="filter-form laporan-filter">
                <div class="filter-group">
                    <label>Bulan</label>
                    <select name="bulan">
                        <option value="1" <?= $bulan == 1 ? 'selected' : ''; ?>>Januari</option>
                        <option value="2" <?= $bulan == 2 ? 'selected' : ''; ?>>Februari</option>
                        <option value="3" <?= $bulan == 3 ? 'selected' : ''; ?>>Maret</option>
                        <option value="4" <?= $bulan == 4 ? 'selected' : ''; ?>>April</option>
                        <option value="5" <?= $bulan == 5 ? 'selected' : ''; ?>>Mei</option>
                        <option value="6" <?= $bulan == 6 ? 'selected' : ''; ?>>Juni</option>
                        <option value="7" <?= $bulan == 7 ? 'selected' : ''; ?>>Juli</option>
                        <option value="8" <?= $bulan == 8 ? 'selected' : ''; ?>>Agustus</option>
                        <option value="9" <?= $bulan == 9 ? 'selected' : ''; ?>>September</option>
                        <option value="10" <?= $bulan == 10 ? 'selected' : ''; ?>>Oktober</option>
                        <option value="11" <?= $bulan == 11 ? 'selected' : ''; ?>>November</option>
                        <option value="12" <?= $bulan == 12 ? 'selected' : ''; ?>>Desember</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Tahun</label>
                    <input type="number" name="tahun" value="<?= htmlspecialchars($tahun); ?>">
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                </div>
            </form>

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
                    <h3>Saldo Bulan Ini</h3>
                    <p>Rp <?= number_format($saldo, 0, ',', '.'); ?></p>
                </div>
            </div>

            <h3>Detail Transaksi</h3>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while ($row = pg_fetch_assoc($result_transaksi)) :
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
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

                    <?php if (pg_num_rows($result_transaksi) == 0) : ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">Belum ada transaksi pada bulan ini.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>