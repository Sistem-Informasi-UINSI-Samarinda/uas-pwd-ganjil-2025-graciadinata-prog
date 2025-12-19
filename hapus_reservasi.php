<?php
include 'config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $delete = mysqli_query($conn, "DELETE FROM reservasi WHERE id='$id'");

    if ($delete) {
        echo "<script>alert('Data reservasi berhasil dihapus!'); window.location='data_reservasi.php';</script>";
    } else {
        echo "Gagal menghapus data.";
    }
}
?>