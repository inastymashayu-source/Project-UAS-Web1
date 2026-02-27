<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {

    $nama_customer = $_POST['nama_customer'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    $query = "INSERT INTO customer (nama_customer, no_hp, alamat) 
              VALUES ('$nama_customer', '$no_hp', '$alamat')";

    $simpan = mysqli_query($conn, $query);

    if ($simpan) {
        echo "<script>
                alert('Data berhasil ditambahkan!');
                window.location='customer.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal ditambahkan!');
              </script>";
    }
}
?>

<h2>Tambah Customer</h2>

<form method="POST">
    <table>
        <tr>
            <td>Nama Customer</td>
            <td><input type="text" name="nama_customer" required></td>
        </tr>

        <tr>
            <td>No HP</td>
            <td><input type="text" name="no_hp" required></td>
        </tr>

        <tr>
            <td>Alamat</td>
            <td><textarea name="alamat" required></textarea></td>
        </tr>

        <tr>
            <td></td>
            <td>
                <button type="submit" name="simpan">Simpan</button>
                <a href="customer.php">Kembali</a>
            </td>
        </tr>
    </table>
</form>