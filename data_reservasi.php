<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Reservasi - Glow Salon</title>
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
        <h2>Daftar Reservasi Pelanggan</h2>
        <p>Berikut adalah data pelanggan yang telah melakukan reservasi/konsultasi.</p>
        
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; margin-top: 20px;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>WhatsApp</th>
                    <th>Tanggal Janji</th>
                    <th>Pesan/Konsultasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($conn, "SELECT * FROM reservasi ORDER BY tanggal_janji DESC");
                $no = 1;
                if (mysqli_num_rows($query) > 0) {
                    while($row = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
                    <td>
                        <a href="https://wa.me/<?= $row['whatsapp']; ?>" target="_blank" style="color: #25D366; font-weight: bold;">
                            <?= $row['whatsapp']; ?>
                        </a>
                    </td>
                    <td><?= date('d F Y', strtotime($row['tanggal_janji'])); ?></td>
                    <td><?= nl2br(htmlspecialchars($row['pesan'])); ?></td>
                    <td>
                        <a href="hapus_reservasi.php?id=<?= $row['id']; ?>" onclick="return confirm('Hapus data reservasi ini?')" style="color: red;">Hapus</a>
                    </td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>Belum ada data reservasi.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>