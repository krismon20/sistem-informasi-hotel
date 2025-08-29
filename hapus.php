<?php
include 'koneksidb.php';

// menyimpan data id kedalam variabel
$id_akun  = $_GET['id_akun'];

// query SQL untuk delete data
$query = "DELETE FROM akun WHERE id_akun='$id_akun'";
mysqli_query($conn, $query);

// mengalihkan ke halaman tabel
header("location:halamanutamadb.php");
?>
