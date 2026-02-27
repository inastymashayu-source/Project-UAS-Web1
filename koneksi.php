<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_kasir";

// Membuat koneksi
$conn = new mysqli(hostname: $host, username: $user, password: $password, database: $dbname);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Opsional: hapus baris ini jika sudah berhasil agar tidak muncul tulisan di atas web
// echo "Koneksi berhasil!"; 
?>