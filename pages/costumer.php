<?php
include "koneksi.php";
?>

<h2>Data Costumer</h2>

<a href="tambah_costumer.php">tambah Costumer</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>No HP</th>
        <th>Alamat</th>
    </tr>

    <?php
    $no = 1;
    // Mengambil data dari tabel_costumer sesuai di database kamu
    $data = mysqli_query($conn, "SELECT * FROM tabel_costumer");
    
    while ($d = mysqli_fetch_assoc($data)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $d['nama_costumer']; ?></td>
        <td><?php echo $d['no_hp']; ?></td>
        <td><?php echo $d['alamat']; ?></td>
    </tr>
    <?php } ?>
</table>