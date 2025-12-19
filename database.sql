CREATE TABLE treatments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    deskripsi TEXT
);

CREATE TABLE reservasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100),
    whatsapp VARCHAR(20),
    tanggal_janji DATE,
    pesan TEXT
);