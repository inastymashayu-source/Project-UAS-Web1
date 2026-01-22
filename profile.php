<?php
include 'koneksi.php';

$id = 1; // contoh user login

$query = mysqli_query($conn, "SELECT * FROM user WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];

    mysqli_query($conn, "UPDATE user SET nama='$nama', email='$email' WHERE id='$id'");
    header("Location: profile.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
</head>
<body>

<h2>Edit Profile</h2>

<form method="POST">
    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= $data['nama']; ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= $data['email']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>