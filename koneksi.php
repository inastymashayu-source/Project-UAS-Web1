<?php
$host = "localhost"; // Alamat server database (biasanya localhost)
$user  = "root";
$password = "";      // Password untuk login (biasanya kosong untuk localhost)
$dbname = "db_kasir"; // Nama database yang ingin diakses

// Membuat koneksi
$conn = new mysqli($host, $user, $password, $dbname);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

echo "Koneksi berhasil!";
?>