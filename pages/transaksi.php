<?php
include '../config/database.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$tipe = isset($_GET['tipe']) ? $_GET['tipe'] : '';
$tanggal_awal = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : '';
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : '';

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
    WHERE 1=1
";

$params = [];
$param_index = 1;

if (!empty($search)) {
    $query .= " AND transaksi.keterangan ILIKE $" . $param_index;
    $params[] = "%" . $search . "%";
    $param_index++;
}

if (!empty($tipe)) {
    $query .= " AND transaksi.tipe = $" . $param_index;
    $params[] = $tipe;
    $param_index++;
}

if (!empty($tanggal_awal)) {
    $query .= " AND transaksi.tanggal >= $" . $param_index;
    $params[] = $tanggal_awal;
    $param_index++;
}

if (!empty($tanggal_akhir)) {
    $query .= " AND transaksi.tanggal <= $" . $param_index;
    $params[] = $tanggal_akhir;
    $param_index++;
}

$query .= " ORDER BY transaksi.tanggal DESC, transaksi.id DESC";

$result = pg_query_params($conn, $query, $params);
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

            <form method="GET" class="filter-form">
                <div class="filter-group">
                    <label>Search Keterangan</label>
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Contoh: makan, gaji, internet"
                        value="<?= htmlspecialchars($search); ?>"
                    >
                </div>

                <div class="filter-group">
                    <label>Tipe</label>
                    <select name="tipe">
                        <option value="">Semua Tipe</option>
                        <option value="pemasukan" <?= $tipe == 'pemasukan' ? 'selected' : ''; ?>>
                            Pemasukan
                        </option>
                        <option value="pengeluaran" <?= $tipe == 'pengeluaran' ? 'selected' : ''; ?>>
                            Pengeluaran
                        </option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Tanggal Awal</label>
                    <input 
                        type="date" 
                        name="tanggal_awal" 
                        value="<?= htmlspecialchars($tanggal_awal); ?>"
                    >
                </div>

                <div class="filter-group">
                    <label>Tanggal Akhir</label>
                    <input 
                        type="date" 
                        name="tanggal_akhir" 
                        value="<?= htmlspecialchars($tanggal_akhir); ?>"
                    >
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="transaksi.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>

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
                        <td colspan="7" style="text-align:center;">Data transaksi tidak ditemukan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>