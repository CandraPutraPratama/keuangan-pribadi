<?php
include '../config/database.php';

$id = $_GET['id'];

$query_transaksi = "SELECT * FROM transaksi WHERE id = $1";
$result_transaksi = pg_query_params($conn, $query_transaksi, array($id));
$data = pg_fetch_assoc($result_transaksi);

if (!$data) {
    echo "<script>
            alert('Data transaksi tidak ditemukan');
            window.location.href = 'transaksi.php';
          </script>";
    exit;
}

$query_kategori = "SELECT * FROM kategori ORDER BY tipe ASC, nama_kategori ASC";
$result_kategori = pg_query($conn, $query_kategori);

if (isset($_POST['update'])) {
    $kategori_id = $_POST['kategori_id'];
    $tanggal = $_POST['tanggal'];
    $tipe = $_POST['tipe'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];

    $query_update = "UPDATE transaksi 
                     SET kategori_id = $1, tanggal = $2, tipe = $3, jumlah = $4, keterangan = $5
                     WHERE id = $6";

    $result_update = pg_query_params($conn, $query_update, array(
        $kategori_id,
        $tanggal,
        $tipe,
        $jumlah,
        $keterangan,
        $id
    ));

    if ($result_update) {
        echo "<script>
                alert('Transaksi berhasil diupdate');
                window.location.href = 'transaksi.php';
              </script>";
    } else {
        echo "<script>
                alert('Transaksi gagal diupdate');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaksi</title>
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
            <h1>Edit Transaksi</h1>
            <p>Ubah data pemasukan atau pengeluaran.</p>
        </div>

        <div class="card">
            <form method="POST">
                <div class="form-group">
                    <label>Tanggal</label>
                    <input 
                        type="date" 
                        name="tanggal" 
                        value="<?= $data['tanggal']; ?>" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Tipe</label>
                    <select name="tipe" required>
                        <option value="pemasukan" <?= $data['tipe'] == 'pemasukan' ? 'selected' : ''; ?>>
                            Pemasukan
                        </option>
                        <option value="pengeluaran" <?= $data['tipe'] == 'pengeluaran' ? 'selected' : ''; ?>>
                            Pengeluaran
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori_id" required>
                        <?php while ($kategori = pg_fetch_assoc($result_kategori)) : ?>
                            <option 
                                value="<?= $kategori['id']; ?>"
                                <?= $kategori['id'] == $data['kategori_id'] ? 'selected' : ''; ?>
                            >
                                <?= ucfirst($kategori['tipe']); ?> - <?= htmlspecialchars($kategori['nama_kategori']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <input 
                        type="number" 
                        name="jumlah" 
                        value="<?= $data['jumlah']; ?>" 
                        min="0" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea 
                        name="keterangan" 
                        rows="4"
                    ><?= htmlspecialchars($data['keterangan']); ?></textarea>
                </div>

                <button type="submit" name="update" class="btn btn-primary">Update</button>
                <a href="transaksi.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </main>
</div>

</body>
</html>