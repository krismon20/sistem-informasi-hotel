<?php
include 'koneksidb.php';

// menyimpan data kedalam variabel
$id_pembayaran    = $_POST['id_pembayaran'];
$metode_pembayaran  = $_POST['metode_pembayaran'];
$tanggal_pembayaran = $_POST['tanggal_pembayaran'];
$jmlh_pembayaran = $_POST['jmlh_pembayaran'];
$status_pembayaran = $_POST['status_pembayaran'];
$id_pemesanan = $_POST['id_pemesanan'];

// query SQL untuk update data
$sql = "UPDATE pembayaran 
        SET metode_pembayaran='$metode_pembayaran', tanggal_pembayaran='$tanggal_pembayaran', jmlh_pembayaran='$jmlh_pembayaran', status_pembayaran='$status_pembayaran', id_pemesanan='$id_pemesanan' 
        WHERE id_pembayaran='$id_pembayaran'";
mysqli_query($conn, $sql);

echo "<script type='text/javascript'>alert('Data dengan ID pembayaran $id_pembayaran telah berhasil di update');document.location='halaman_pembayaran.php';</script>";

// mengalihkan ke halaman view tabel
//header("location:halaman_pembayaran.php");
?>
