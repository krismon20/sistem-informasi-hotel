<?php
include 'koneksidb.php';

// menyimpan data kedalam variabel
$id_hotel   = $_POST['id_hotel'];
$nama_hotel = $_POST['nama_hotel'];
$alamat     = $_POST['alamat'];
$fasilitas  = $_POST['fasilitas'];
$email      = $_POST['email'];

// query SQL untuk update data
$sql = "UPDATE hotel SET nama_hotel='$nama_hotel', alamat='$alamat', fasilitas='$fasilitas', email='$email' WHERE id_hotel='$id_hotel'";
mysqli_query($conn, $sql);

echo "<script type='text/javascript'>alert('Data dengan ID hotel $id_hotel telah berhasil di update');document.location='halamanhotel.php';</script>";

// mengalihkan ke halaman view tabel
//header("location:halamanutama_hotel.php");
?>