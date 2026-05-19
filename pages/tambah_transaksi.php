<?php
include '../config/database.php';

$query_kategori = "SELECT * FROM kategori ORDER BY tipe ASC, nama_kategori ASC";
$result_kategori = pg_query($conn, $query_kategori);

if (isset($_POST['simpan'])) {
    $kategori_id = $_POST['kategori_id'];
    $tanggal = $_POST['tanggal'];
    $tipe = $_POST['tipe'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];

    $query = "INSERT INTO transaksi (kategori_id, tanggal, tipe, jumlah, keterangan)
              VALUES ($1, $2, $3, $4, $5)";

    $result = pg_query_params($conn, $query, array(
        $kategori_id,
        $tanggal,
        $tipe,
        $jumlah,
        $keterangan
    ));

    if ($result) {
        echo "<script>
                alert('Transaksi berhasil ditambahkan');
                window.location.href = 'transaksi.php';
              </script>";
    } else {
        echo "<script>
                alert('Transaksi gagal ditambahkan');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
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
            <h1>Tambah Transaksi</h1>
            <p>Catat pemasukan atau pengeluaran baru.</p>
        </div>

        <div class="card">
            <form method="POST">
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" required>
                </div>

                <div class="form-group">
                    <label>Tipe</label>
                    <select name="tipe" required>
                        <option value="">-- Pilih Tipe --</option>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php while ($kategori = pg_fetch_assoc($result_kategori)) : ?>
                            <option value="<?= $kategori['id']; ?>">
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
                        placeholder="Contoh: 50000" 
                        min="0" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea 
                        name="keterangan" 
                        rows="4" 
                        placeholder="Contoh: Makan siang, gaji bulanan, bayar internet"
                    ></textarea>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                <a href="transaksi.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </main>
</div>

</body>
</html>