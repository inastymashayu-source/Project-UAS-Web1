<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama_customer = $_POST['nama_costumer'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    // Pastikan nama tabel adalah tabel_costumer sesuai database kamu
    $query = "INSERT INTO tabel_costumer (nama_costumer, no_hp, alamat) VALUES ('$nama_customer', '$no_hp', '$alamat')";
    
    $simpan = mysqli_query($conn, $query);

    if ($simpan) {
        echo "<script>
            alert('Data berhasil ditambahkan!');
            window.location='dashboard2.php?page=costumer';
        </script>";
    } else {
        echo "<script>
            alert('Data gagal ditambahkan!');
            window.location='dashboard2.php?page=costumer';
        </script>";
    }
}
?>

<h2>Tambah Costumer</h2>
<form method="POST">
    <table>
        <tr>
            <td>Nama</td>
            <td><input type="text" name="nama_costumer" required></td>
        </tr>
        <tr>
            <td>No HP</td>
            <td><input type="number" name="no_hp" required></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><input type="text" name="alamat" required></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit" name="simpan">Simpan Data</button></td>
        </tr>
    </table>
</form>