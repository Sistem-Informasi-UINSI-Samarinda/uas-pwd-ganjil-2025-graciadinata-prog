<?php 
include 'config/koneksi.php';

if(isset($_POST['simpan'])) {
    $nama = $_POST['nama_layanan'];
    $harga = $_POST['harga'];
    $desc = $_POST['deskripsi'];

    $query = mysqli_query($conn, "INSERT INTO treatments VALUES('', '$nama', '$harga', '$desc')");
    
    if($query) {
        header("Location: data_treatment.php");
        exit();
    }
}
?> 
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Treatment - Glow Salon</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav>
        <div class="logo">GLOW SALON</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="data_treatment.php">Treatment</a></li>
            <li><a href="reservasi.php">Reservasi</a></li>
            <li><a href="data_reservasi.php">Data Reservasi</a></li>
            <li><a href="about.php">About</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Tambah Treatment Baru</h2>
        <form method="POST">
            <label>Nama Layanan</label>
            <input type="text" name="nama_layanan" required>
            
            <label>Harga (Rp)</label>
            <input type="number" name="harga" required>

            <label>Foto Treatment</label>
             <input type="file" name="gambar_upload"> <button type="submit" name="simpan">Simpan Treatment</button>
            
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4"></textarea>
            
            <button type="submit" name="simpan">Simpan Data</button>
            <a href="data_treatment.php" class="btn-batal">Batal & Kembali</a>
        </form>
    </div>

</body>
</html>