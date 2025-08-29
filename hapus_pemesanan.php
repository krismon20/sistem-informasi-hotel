<?php
include 'koneksidb.php';

// menyimpan data id kedalam variabel
$id_pemesanan = $_GET['id_pemesanan'];

// query SQL untuk delete data
$query = "DELETE FROM pemesanan WHERE id_pemesanan='$id_pemesanan'";
mysqli_query($conn, $query);

// mengalihkan ke halaman tabel
header("location:halaman_pemesanan.php");
?>
