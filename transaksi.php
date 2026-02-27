<?php
include "koneksi.php";

$query = "SELECT tabel_transaksi.*, tabel_costumer.nama_costumer, produk.nama_produk 
          FROM tabel_transaksi 
          JOIN tabel_costumer ON tabel_transaksi.id_costumer = tabel_costumer.id_costumer 
          JOIN produk ON tabel_transaksi.id_produk = produk.id_produk";

$data = mysqli_query(mysql: $conn, query: $query);
?>

<h2>Data Transaksi</h2>
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Customer</th>
        <th>Produk</th>
        <th>Total Harga</th>
    </tr>
    <?php
    $no = 1;
    while ($d = mysqli_fetch_assoc(result: $data)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $d['nama_costumer']; ?></td>
        <td><?php echo $d['nama_produk']; ?></td>
        <td><?php echo $d['total_harga']; ?></td>
    </tr>
    <?php } ?>
</table>