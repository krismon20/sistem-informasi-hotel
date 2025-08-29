<?php

function simpanpegawai() {
    require ("koneksidb.php");
    $id_pegawai = $_POST['id_pegawai'];
    $nama_pegawai = $_POST['nama_pegawai'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $posisi = $_POST['posisi'];
    $no_telepon = $_POST['no_telepon'];
    $id_akun = $_POST['id_akun'];
    $id_hotel = $_POST['id_hotel'];

    if ($id_pegawai != '') {
        $sql = "INSERT INTO pegawai (id_pegawai, nama_pegawai, tanggal_lahir, jenis_kelamin, alamat, posisi, no_telepon, id_akun, id_hotel) 
                VALUES ('$id_pegawai', '$nama_pegawai', '$tanggal_lahir', '$jenis_kelamin', '$alamat', '$posisi', '$no_telepon', '$id_akun', '$id_hotel')";
        $hasil = mysqli_query($conn, $sql);
        if ($hasil) {
            echo "Data telah ditambahkan";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "ID Pegawai Tidak Boleh Kosong";
    }
}

function updatepegawai($id) {
    require 'koneksidb.php';
    // menyimpan data kedalam variabel
    $id_pegawai = $_POST['id_pegawai'];
    $nama_pegawai = $_POST['nama_pegawai'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $posisi = $_POST['posisi'];
    $no_telepon = $_POST['no_telepon'];
    $id_akun = $_POST['id_akun'];
    $id_hotel = $_POST['id_hotel'];

    // query SQL untuk update data
    $sql = "UPDATE pegawai 
            SET nama_pegawai='$nama_pegawai', tanggal_lahir='$tanggal_lahir', jenis_kelamin='$jenis_kelamin', alamat='$alamat', posisi='$posisi', no_telepon='$no_telepon', id_akun='$id_akun', id_hotel='$id_hotel' 
            WHERE id_pegawai='$id_pegawai'";
    $hasil = mysqli_query($conn, $sql);

    if ($hasil) {
        echo "<script type='text/javascript'>alert('Data dengan ID pegawai $id_pegawai telah berhasil di update');document.location='halaman_pegawai.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
