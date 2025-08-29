<?php
include 'koneksidb.php';

// menyimpan data kedalam variabel
$id_layanan = $_POST['id_layanan'];
$tanggal_layanan = $_POST['tanggal_layanan'];
$jumlah = $_POST['jumlah'];
$id_pemesanan = $_POST['id_pemesanan'];

// query SQL untuk update data
$sql = "UPDATE pemesanan_layanan
        SET tanggal_layanan='$tanggal_layanan', jumlah='$jumlah', id_pemesanan='$id_pemesanan' 
        WHERE id_layanan='$id_layanan'";
mysqli_query($conn, $sql);

if (mysqli_query($conn, $sql)) {
    echo "<script type='text/javascript'>alert('Data dengan ID layanan $id_layanan telah berhasil di update');document.location='halaman_pesanlayan.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}

// mengalihkan ke halaman view tabel
//header("location:halaman_pesanlayan.php");
?>
