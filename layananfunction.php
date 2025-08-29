<?php

function simpanlayanan() {
    require ("koneksidb.php");
    $id_layanan = $_POST['id_layanan'];
    $nama_layanan = $_POST['nama_layanan'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $id_hotel = $_POST['id_hotel'];

    if ($id_layanan != '') {
        $sql = "INSERT INTO layanan (id_layanan, nama_layanan, harga, deskripsi, id_hotel) 
                VALUES ('$id_layanan', '$nama_layanan', '$harga', '$deskripsi', '$id_hotel')";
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

function updatelayanan($id) {
    require 'koneksidb.php';
    // menyimpan data kedalam variabel
    $id_layanan = $_POST['id_layanan'];
    $nama_layanan = $_POST['nama_layanan'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $id_hotel = $_POST['id_hotel'];

    // query SQL untuk update data
    $sql = "UPDATE layanan 
            SET nama_layanan='$nama_layanan', harga='$harga', deskripsi='$deskripsi', id_hotel='$id_hotel' 
            WHERE id_layanan='$id_layanan'";
    $hasil = mysqli_query($conn, $sql);

    if ($hasil) {
        echo "<script type='text/javascript'>alert('Data dengan ID layanan $id_layanan telah berhasil di update');document.location='halamanutama_layanan.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
