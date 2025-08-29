<?php
include 'koneksidb.php';

// menyimpan data id kedalam variabel
$id_pembayaran = $_GET['id_pembayaran'];

// query SQL untuk delete data
$query = "DELETE FROM pembayaran WHERE id_pembayaran='$id_pembayaran'";
mysqli_query($conn, $query);

// mengalihkan ke halaman tabel
header("location:halaman_pembayaran.php");
?>
