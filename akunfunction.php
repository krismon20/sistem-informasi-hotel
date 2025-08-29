<?php

function simpanakun (){
    require ("koneksidb.php");
    $id_akun = $_POST['id_akun'];
    $tipe_akun = $_POST['tipe_akun'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    if($id_akun != '') {
        $sql = "INSERT INTO akun (id_akun, tipe_akun, username, password) VALUES ('$id_akun', '$tipe_akun', '$username', '$password')";
        $hasil = mysqli_query($conn, $sql);
        if ($hasil) {
            echo "Data telah ditambahkan";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "ID Akun Tidak Boleh Kosong";
    }
}

function updateakun ($id){
    require 'koneksidb.php';
    // menyimpan data kedalam variabel
    $id_akun = $_POST['id_akun'];
    $tipe_akun = $_POST['tipe_akun'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // query SQL untuk update data
    $sql = "UPDATE akun SET tipe_akun='$tipe_akun', username='$username', password='$password' WHERE id_akun='$id_akun'";
    $hasil = mysqli_query($conn, $sql);

    if ($hasil) {
        echo "<script type='text/javascript'>alert('Data dengan ID akun $id_akun telah berhasil di update');document.location='halamanutamadb.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
