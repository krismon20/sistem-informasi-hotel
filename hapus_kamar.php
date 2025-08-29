<?php
include 'koneksidb.php';

// menyimpan data id kedalam variabel
$id_kamar = $_GET['id_kamar'];

// query SQL untuk delete data
$query = "DELETE FROM kamar WHERE id_kamar='$id_kamar'";
mysqli_query($conn, $query);

// mengalihkan ke halaman tabel
header("location:halaman_kamar.php");
?>
