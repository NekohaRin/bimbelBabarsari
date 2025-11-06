<?php
include '../koneksi/connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $delete = mysqli_query($connect, "DELETE FROM pendaftar WHERE id = $id");

    if ($delete) {
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location='../index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data!');
                window.history.back();
              </script>";
    }
} else {
    echo "<script>
            alert('ID tidak ditemukan!');
            window.history.back();
          </script>";
}
?>
