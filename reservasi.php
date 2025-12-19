<?php 
include 'config/koneksi.php'; 

if(isset($_POST['kirim'])) {
    $nama = $_POST['nama'];
    $wa = $_POST['whatsapp'];
    $tgl = $_POST['tanggal'];
    $pesan = $_POST['pesan'];

    $query = mysqli_query($conn, "INSERT INTO reservasi VALUES('', '$nama', '$wa', '$tgl', '$pesan')");
    
    if($query) {
        echo "<script>alert('Reservasi Berhasil Terkirim!'); window.location='reservasi.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reservasi - Glow Salon</title>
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
        <h1>Reservasi & Konsultasi</h1>
        
        <div style="background: #fff0f5; padding: 20px; border-radius: 10px; display: inline-block; margin-bottom: 30px; border: 1px dashed #ff4d94;">
            <h3>Hubungi Kami Langsung:</h3>
            <p>📱 WhatsApp: <strong>0812-3456-7890</strong></p>
            <p>📧 Email: <strong>halo@glowsalon.com</strong></p>
            <p>📍 Alamat: <strong>Jl. Kecantikan No. 123, Samarinda</strong></p>
        </div>

        <p>Atau isi form di bawah ini untuk mengatur jadwal kunjungan Anda:</p>
        
        <form method="POST" style="max-width: 500px; margin: 0 auto; text-align: left;">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
            
            <label>Nomor WhatsApp</label>
            <input type="text" name="whatsapp" placeholder="0812xxxx" required>
            
            <label>Tanggal Kunjungan</label>
            <input type="date" name="tanggal" required style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px;">
            
            <label>Konsultasi / Pesan</label>
            <textarea name="pesan" rows="4"></textarea>
            
            <button type="submit" name="kirim" style="width: 100%;">Kirim Reservasi</button>
        </form>
    </div>
</body>
</html>