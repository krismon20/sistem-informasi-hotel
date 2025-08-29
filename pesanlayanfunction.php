<?php

function simpanpesanlayan() {
    require ("koneksidb.php");
    $id_layanan = $_POST['id_layanan'];
    $tanggal_layanan = $_POST['tanggal_layanan'];
    $jumlah = $_POST['jumlah'];
    $id_pemesanan = $_POST['id_pemesanan'];

    if ($id_layanan != '') {
        $sql = "INSERT INTO layanan (id_layanan, tanggal_layanan, jumlah, id_pemesanan) 
                VALUES ('$id_layanan', '$tanggal_layanan', '$jumlah', '$id_pemesanan')";
        $hasil = mysqli_query($conn, $sql);
        if ($hasil) {
            echo "Data telah ditambahkan";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "ID Layanan Tidak Boleh Kosong";
    }
}

function updatepesanlayan($id) {
    require 'koneksidb.php';
    // menyimpan data kedalam variabel
    $id_layanan = $_POST['id_layanan'];
    $tanggal_layanan = $_POST['tanggal_layanan'];
    $jumlah = $_POST['jumlah'];
    $id_pemesanan = $_POST['id_pemesanan'];

    // query SQL untuk update data
    $sql = "UPDATE pemesanan_layanan
            SET tanggal_layanan='$tanggal_layanan', jumlah='$jumlah', id_pemesanan='$id_pemesanan' 
            WHERE id_layanan='$id_layanan'";
    $hasil = mysqli_query($conn, $sql);

    if ($hasil) {
        echo "<script type='text/javascript'>alert('Data dengan ID layanan $id_layanan telah berhasil di update');document.location='halaman_pesanlayan.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
