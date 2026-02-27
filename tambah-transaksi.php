<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {

    $customer = $_POST['costumer'];
    $produk = $_POST['produk'];
    $jumlah = $_POST['jumlah'];
    $tanggal = date("Y-m-d");

    $ambil_harga = mysqli_query($conn, 
        "SELECT harga FROM produk WHERE id_produk='$produk'");
    $harga = mysqli_fetch_assoc($ambil_harga)['harga'];

    $total = $harga * $jumlah;

    mysqli_query($conn, "INSERT INTO transaksi 
        (id_costumer, id_produk, jumlah, total_harga, tanggal)
        VALUES ('$customer','$produk','$jumlah','$total','$tanggal')");

    header("Location: transaksi.php");
}
?>

<h2>Tambah Transaksi</h2>

<form method="POST">

Customer :
<select name="costumer">
<?php
$cust = mysqli_query(mysql: $conn, query: "SELECT * FROM costumer");
while ($c = mysqli_fetch_assoc(result: $cust)) {
?>
<option value="<?= $c['id_costumer'] ?>">
    <?= $c['nama_costumer'] ?>
</option>
<?php } ?>
</select>
<br><br>

Produk :
<select name="produk">
<?php
$prod = mysqli_query(mysql: $conn, query: "SELECT * FROM produk");
while ($p = mysqli_fetch_assoc(result: $prod)) {
?>
<option value="<?= $p['id_produk'] ?>">
    <?= $p['nama_produk'] ?>
</option>
<?php } ?>
</select>
<br><br>

Jumlah :
<input type="number" name="jumlah" required><br><br>

<button type="submit" name="simpan">Simpan</button>

</form>