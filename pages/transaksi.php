<?php
include '../config/database.php';

$query = "
    SELECT 
        transaksi.id,
        transaksi.tanggal,
        transaksi.tipe,
        transaksi.jumlah,
        transaksi.keterangan,
        kategori.nama_kategori
    FROM transaksi
    JOIN kategori ON transaksi.kategori_id = kategori.id
    ORDER BY transaksi.tanggal DESC, transaksi.id DESC
";

$result = pg_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <aside class="sidebar">
        <h2>KeuanganKu</h2>

        <a href="../index.php">Dashboard</a>
        <a href="kategori.php">Kategori</a>
        <a href="transaksi.php" class="active">Transaksi</a>
        <a href="laporan.php">Laporan</a>
    </aside>

    <main class="content">
        <div class="header">
            <h1>Data Transaksi</h1>
            <p>Kelola pemasukan dan pengeluaran kamu.</p>
        </div>

        <div class="card">
            <a href="tambah_transaksi.php" class="btn btn-primary">+ Tambah Transaksi</a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while ($row = pg_fetch_assoc($result)) :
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
                        <td>
                            <a href="edit_transaksi.php?id=<?= $row['id']; ?>" class="btn btn-warning">Edit</a>
                            <a href="hapus_transaksi.php?id=<?= $row['id']; ?>" 
                               class="btn btn-danger"
                               onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>

                    <?php if (pg_num_rows($result) == 0) : ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">Belum ada data transaksi.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>