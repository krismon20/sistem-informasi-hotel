<?php
include 'koneksidb.php';

// menyimpan data kedalam variabel
$id_kamar       = $_POST['id_kamar'];
$tipe_kamar     = $_POST['tipe_kamar'];
$nomor_kamar    = $_POST['nomor_kamar'];
$harga          = $_POST['harga'];
$status_kamar   = $_POST['status_kamar'];
$informasi_kamar = $_POST['informasi_kamar'];
$id_hotel       = $_POST['id_hotel'];

// query SQL untuk update data
$sql = "UPDATE kamar SET tipe_kamar='$tipe_kamar', nomor_kamar='$nomor_kamar', harga='$harga', status_kamar='$status_kamar', informasi_kamar='$informasi_kamar', id_hotel='$id_hotel' WHERE id_kamar='$id_kamar'";
mysqli_query($conn, $sql);

echo "<script type='text/javascript'>alert('Data dengan ID kamar $id_kamar telah berhasil di update');document.location='halaman_kamar.php';</script>";

// mengalihkan ke halaman view tabel
//header("location:halamanutama_kamar.php");
?>
