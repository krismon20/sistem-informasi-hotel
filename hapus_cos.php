<?php
include 'koneksidb.php';

// menyimpan data id kedalam variabel
$id_customer = $_GET['id_customer'];

// query SQL untuk delete data
$query = "DELETE FROM customer WHERE id_customer='$id_customer'";
mysqli_query($conn, $query);

// mengalihkan ke halaman tabel
header("location:halamanutama_cos.php");
?>
