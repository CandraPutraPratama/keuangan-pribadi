<?php
include '../config/database.php';

if (isset($_POST['simpan'])) {
    $nama_kategori = $_POST['nama_kategori'];
    $tipe = $_POST['tipe'];

    $query = "INSERT INTO kategori (nama_kategori, tipe) VALUES ($1, $2)";
    $result = pg_query_params($conn, $query, array($nama_kategori, $tipe));

    if ($result) {
        echo "<script>
                alert('Kategori berhasil ditambahkan');
                window.location.href = 'kategori.php';
              </script>";
    } else {
        echo "<script>
                alert('Kategori gagal ditambahkan');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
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
            <h1>Tambah Kategori</h1>
            <p>Tambahkan kategori pemasukan atau pengeluaran.</p>
        </div>

        <div class="card">
            <form method="POST">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" placeholder="Contoh: Makan, Gaji, Transport" required>
                </div>

                <div class="form-group">
                    <label>Tipe</label>
                    <select name="tipe" required>
                        <option value="">-- Pilih Tipe --</option>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                <a href="kategori.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </main>
</div>

</body>
</html>