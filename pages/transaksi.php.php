<?php
include "koneksi.php";
?>
<h2>Data Transaksi</h2>
<a href="tambah_transaksi.php">Tambah Transaksi</a>
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Customer</th>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Total Harga</th>
        <th>Tanggal</th>
    </tr>
    <?php
    $no = 1;
    // Gunakan nama tabel yang benar: tabel_transaksi dan tabel_costumer
    $query = "SELECT tabel_transaksi.*, tabel_costumer.nama_costumer, produk.nama_produk 
              FROM tabel_transaksi 
              JOIN tabel_costumer ON tabel_transaksi.id_costumer = tabel_costumer.id_costumer 
              JOIN produk ON tabel_transaksi.id_produk = produk.id_produk";
    
    // Hapus tulisan mysql: dan query:
    $data = mysqli_query(mysql: $conn, query: $query);

    // Cek apakah data ada
    if (mysqli_num_rows($data) > 0) {
        // Hapus tulisan result:
        while ($d = mysqli_fetch_assoc(result: $data)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $d['nama_costumer']; ?></td>
            <td><?php echo $d['nama_produk']; ?></td>
            <td><?php echo $d['jumlah']; ?></td>
            <td><?php echo $d['total_harga']; ?></td>
            <td><?php echo $d['tanggal']; ?></td>
        </tr>
        <?php 
        } 
    } else {
        echo "<tr><td colspan='6'>Data masih kosong atau ID tidak cocok</td></tr>";
    }
    ?>
</table>