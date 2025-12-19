<?php
include 'config/koneksi.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM treatments WHERE id='$id'");
header("Location: data_treatment.php");
?>