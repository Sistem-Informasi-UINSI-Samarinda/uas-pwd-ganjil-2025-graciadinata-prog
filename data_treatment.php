<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Treatment - Glow Salon</title>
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
        <h2>Daftar Layanan Treatment</h2>
        <p>Kelola daftar layanan kecantikan di sini.</p>
        
        <a href="tambah_treatment.php" class="btn-tambah" style="margin-bottom: 20px; display: inline-block;">+ Tambah Treatment</a>
        
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background-color: #ff4d94; color: black;">
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($conn, "SELECT * FROM treatments");
                $no = 1;
                while($row = mysqli_fetch_assoc($query)) {
                    // Cek jika gambar ada di folder assets/img/
                    $foto = !empty($row['gambar']) ? $row['gambar'] : 'default.jpg';
                ?>
                <tr style="text-align: center;">
                    <td><?= $no++; ?></td>
                    <td>
                        <img src="assets/img/<?= $foto; ?>" alt="foto" 
                             style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px; border: 1px solid #ff4d94;">
                    </td>
                    <td style="text-align: left; font-weight: bold;"><?= htmlspecialchars($row['nama_layanan']); ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="edit_treatment.php?id=<?= $row['id']; ?>" style="color: blue; text-decoration: none;">Edit</a> | 
                        <a href="hapus.php?id=<?= $row['id']; ?>" 
                           onclick="return confirm('Yakin ingin menghapus layanan ini?')" 
                           style="color: red; text-decoration: none;">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>