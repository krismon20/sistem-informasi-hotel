<?php

function simpancustomer() {
    require ("koneksidb.php");
    $id_customer = $_POST['id_customer'];
    $nama_customer = $_POST['nama_customer'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $kebangsaan = $_POST['kebangsaan'];
    $no_telepon = $_POST['no_telepon'];
    $email = $_POST['email'];
    $id_akun = $_POST['id_akun'];

    if ($id_customer != '') {
        $sql = "INSERT INTO customer (id_customer, nama_customer, tanggal_lahir, jenis_kelamin, alamat, kebangsaan, no_telepon, email, id_akun) 
                VALUES ('$id_customer', '$nama_customer', '$tanggal_lahir', '$jenis_kelamin', '$alamat', '$kebangsaan', '$no_telepon', '$email', '$id_akun')";
        $hasil = mysqli_query($conn, $sql);
        if ($hasil) {
            echo "Data telah ditambahkan";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "ID Customer Tidak Boleh Kosong";
    }
}

function updatecustomer($id) {
    require 'koneksidb.php';
    // menyimpan data kedalam variabel
    $id_customer = $_POST['id_customer'];
    $nama_customer = $_POST['nama_customer'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $kebangsaan = $_POST['kebangsaan'];
    $no_telepon = $_POST['no_telepon'];
    $email = $_POST['email'];
    $id_akun = $_POST['id_akun'];

    // query SQL untuk update data
    $sql = "UPDATE customer 
            SET nama_customer='$nama_customer', tanggal_lahir='$tanggal_lahir', jenis_kelamin='$jenis_kelamin', alamat='$alamat', 
                kebangsaan='$kebangsaan', no_telepon='$no_telepon', email='$email', id_akun='$id_akun' 
            WHERE id_customer='$id_customer'";
    $hasil = mysqli_query($conn, $sql);

    if ($hasil) {
        echo "<script type='text/javascript'>alert('Data dengan ID customer $id_customer telah berhasil di update');document.location='halamanutama_cos.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
