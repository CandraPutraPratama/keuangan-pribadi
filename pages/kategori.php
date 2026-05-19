<?php
include '../config/database.php';

$query = "SELECT * FROM kategori ORDER BY id DESC";
$result = pg_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <aside class="sidebar">
        <h2>KeuanganKu</h2>

        <a href="../index.php">Dashboard</a>
        <a href="kategori.php" class="active">Kategori</a>
        <a href="transaksi.php">Transaksi</a>
        <a href="laporan.php">Laporan</a>
    </aside>

    <main class="content">
        <div class="header">
            <h1>Data Kategori</h1>
            <p>Kelola kategori pemasukan dan pengeluaran.</p>
        </div>

        <div class="card">
            <a href="tambah_kategori.php" class="btn btn-primary">+ Tambah Kategori</a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Tipe</th>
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
                        <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                        <td>
                            <span class="badge <?= $row['tipe'] == 'pemasukan' ? 'badge-income' : 'badge-expense'; ?>">
                                <?= ucfirst($row['tipe']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit_kategori.php?id=<?= $row['id']; ?>" class="btn btn-warning">Edit</a>
                            <a href="hapus_kategori.php?id=<?= $row['id']; ?>" 
                               class="btn btn-danger"
                               onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>

                    <?php if (pg_num_rows($result) == 0) : ?>
                    <tr>
                        <td colspan="4" style="text-align:center;">Belum ada data kategori.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>