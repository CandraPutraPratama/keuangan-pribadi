<?php
include '../config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM kategori WHERE id = $1";
    $result = pg_query_params($conn, $query, array($id));

    if ($result) {
        echo "<script>
                alert('Kategori berhasil dihapus');
                window.location.href = 'kategori.php';
              </script>";
    } else {
        echo "<script>
                alert('Kategori gagal dihapus');
                window.location.href = 'kategori.php';
              </script>";
    }
} else {
    echo "<script>
            alert('ID kategori tidak ditemukan');
            window.location.href = 'kategori.php';
          </script>";
}
?>