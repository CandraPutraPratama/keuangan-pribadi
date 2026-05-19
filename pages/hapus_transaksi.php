<?php
include '../config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM transaksi WHERE id = $1";
    $result = pg_query_params($conn, $query, array($id));

    if ($result) {
        echo "<script>
                alert('Transaksi berhasil dihapus');
                window.location.href = 'transaksi.php';
              </script>";
    } else {
        echo "<script>
                alert('Transaksi gagal dihapus');
                window.location.href = 'transaksi.php';
              </script>";
    }
} else {
    echo "<script>
            alert('ID transaksi tidak ditemukan');
            window.location.href = 'transaksi.php';
          </script>";
}
?>