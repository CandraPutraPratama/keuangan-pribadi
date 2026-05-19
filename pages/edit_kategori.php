<?php
include '../config/database.php';

$id = $_GET['id'];

$query = "SELECT * FROM kategori WHERE id = $1";
$result = pg_query_params($conn, $query, array($id));
$data = pg_fetch_assoc($result);

if (!$data) {
    echo "<script>
            alert('Data kategori tidak ditemukan');
            window.location.href = 'kategori.php';
          </script>";
    exit;
}

if (isset($_POST['update'])) {
    $nama_kategori = $_POST['nama_kategori'];
    $tipe = $_POST['tipe'];

    $query_update = "UPDATE kategori SET nama_kategori = $1, tipe = $2 WHERE id = $3";
    $result_update = pg_query_params($conn, $query_update, array($nama_kategori, $tipe, $id));

    if ($result_update) {
        echo "<script>
                alert('Kategori berhasil diupdate');
                window.location.href = 'kategori.php';
              </script>";
    } else {
        echo "<script>
                alert('Kategori gagal diupdate');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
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
            <h1>Edit Kategori</h1>
            <p>Ubah data kategori pemasukan atau pengeluaran.</p>
        </div>

        <div class="card">
            <form method="POST">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input 
                        type="text" 
                        name="nama_kategori" 
                        value="<?= htmlspecialchars($data['nama_kategori']); ?>" 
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

                <button type="submit" name="update" class="btn btn-primary">Update</button>
                <a href="kategori.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </main>
</div>

</body>
</html>