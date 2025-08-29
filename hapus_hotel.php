<?php
include 'koneksidb.php';

// menyimpan data id kedalam variabel
$id_hotel = $_GET['id_hotel'];

// query SQL untuk delete data
$query = "DELETE FROM hotel WHERE id_hotel='$id_hotel'";
mysqli_query($conn, $query);

// mengalihkan ke halaman tabel
header("location:halamanhotel.php");
?>
