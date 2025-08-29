<?php
include 'koneksidb.php';

// menyimpan data kedalam variabel
$id_layanan    = $_POST['id_layanan'];
$nama_layanan  = $_POST['nama_layanan'];
$harga         = $_POST['harga'];
$deskripsi     = $_POST['deskripsi'];
$id_hotel      = $_POST['id_hotel'];

// query SQL untuk update data
$sql = "UPDATE layanan 
        SET nama_layanan='$nama_layanan', harga='$harga', deskripsi='$deskripsi', id_hotel='$id_hotel' 
        WHERE id_layanan='$id_layanan'";
mysqli_query($conn, $sql);

echo "<script type='text/javascript'>alert('Data dengan ID layanan $id_layanan telah berhasil di update');document.location='halaman_layanan.php';</script>";

// mengalihkan ke halaman view tabel
//header("location:halamanutama_layanan.php");
?>
