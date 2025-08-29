<?php
include 'koneksidb.php';
// menyimpan data kedalam variabel
$id_akun    = $_POST['id_akun'];
$tipe_akun  = $_POST['tipe_akun'];
$username   = $_POST['username'];
$password   = $_POST['password'];

// query SQL untuk update data
$sql = "UPDATE akun SET tipe_akun='$tipe_akun', username='$username', password='$password' WHERE id_akun='$id_akun'";
mysqli_query($conn, $sql);

echo "<script type='text/javascript'>alert('Data dengan ID akun $id_akun telah berhasil di update');document.location='halamanutamadb.php';</script>";

// mengalihkan ke halaman view tabel
//header("location:pertemuan301db.php");
?>
