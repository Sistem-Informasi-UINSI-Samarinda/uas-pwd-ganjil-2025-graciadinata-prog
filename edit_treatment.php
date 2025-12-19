<?php
include 'config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM treatments WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])) {
    $nama = $_POST['nama_layanan'];
    $harga = $_POST['harga'];
    $desc = $_POST['deskripsi'];

    $update = mysqli_query($conn, "UPDATE treatments SET nama_layanan='$nama', harga='$harga', deskripsi='$desc' WHERE id='$id'");

    if($update) {
        header("Location: data_treatment.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Treatment</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Treatment</h2>
        <form method="POST">
            <input type="text" name="nama_layanan" value="<?= $row['nama_layanan']; ?>" required>
            <input type="number" name="harga" value="<?= $row['harga']; ?>" required>
            <textarea name="deskripsi"><?= $row['deskripsi']; ?></textarea>
            <button type="submit" name="update">Update Data</button>
        </form>
    </div>
</body>
</html>