<?php
include 'koneksidb.php';

// menyimpan data id kedalam variabel
$id_pegawai = $_GET['id_pegawai'];

// query SQL untuk delete data
$query = "DELETE FROM pegawai WHERE id_pegawai='$id_pegawai'";
mysqli_query($conn, $query);

// mengalihkan ke halaman tabel
header("location:halaman_pegawai.php");
?>
