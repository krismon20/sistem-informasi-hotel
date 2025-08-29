<?php
include 'koneksidb.php';

// menyimpan data id kedalam variabel
$id_layanan = $_GET['id_layanan'];

// query SQL untuk delete data
$query = "DELETE FROM pemesanan_layanan WHERE id_layanan='$id_layanan'";
mysqli_query($conn, $query);

// mengalihkan ke halaman tabel
header("location:halaman_pesanlayan.php");
?>
