<?php

function simpanpemesanan() {
    require ("koneksidb.php");
    $id_pemesanan = $_POST['id_pemesanan'];
    $tanggal_checkin = $_POST['tanggal_checkin'];
    $tanggal_checkout = $_POST['tanggal_checkout'];
    $tipe_tamu = $_POST['tipe_tamu'];
    $jmlh_kamar = $_POST['jmlh_kamar'];
    $jmlh_tamu = $_POST['jmlh_tamu'];
    $id_pegawai = $_POST['id_pegawai'];
    $id_customer = $_POST['id_customer'];
    $id_kamar = $_POST['id_kamar'];

    if ($id_pemesanan != '') {
        $sql = "INSERT INTO pemesanan (id_pemesanan, tanggal_checkin, tanggal_checkout, tipe_tamu, jmlh_kamar, jmlh_tamu, id_pegawai, id_customer, id_kamar) 
                VALUES ('$id_pemesanan', '$tanggal_checkin', '$tanggal_checkout', '$tipe_tamu', '$jmlh_kamar', '$jmlh_tamu', '$id_pegawai', '$id_customer', '$id_kamar')";
        $hasil = mysqli_query($conn, $sql);
        if ($hasil) {
            echo "Data telah ditambahkan";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "ID Pemesanan Tidak Boleh Kosong";
    }
}

function updatepemesanan($id) {
    require 'koneksidb.php';
    // menyimpan data kedalam variabel
    $id_pemesanan = $_POST['id_pemesanan'];
    $tanggal_checkin = $_POST['tanggal_checkin'];
    $tanggal_checkout = $_POST['tanggal_checkout'];
    $tipe_tamu = $_POST['tipe_tamu'];
    $jmlh_kamar = $_POST['jmlh_kamar'];
    $jmlh_tamu = $_POST['jmlh_tamu'];
    $id_pegawai = $_POST['id_pegawai'];
    $id_customer = $_POST['id_customer'];
    $id_kamar = $_POST['id_kamar'];

    // query SQL untuk update data
    $sql = "UPDATE pemesanan 
            SET tanggal_checkin='$tanggal_checkin', tanggal_checkout='$tanggal_checkout', tipe_tamu='$tipe_tamu', jmlh_kamar='$jmlh_kamar', jmlh_tamu='$jmlh_tamu', id_pegawai='$id_pegawai', id_customer='$id_customer', id_kamar='$id_kamar' 
            WHERE id_pemesanan='$id_pemesanan'";
    $hasil = mysqli_query($conn, $sql);

    if ($hasil) {
        echo "<script type='text/javascript'>alert('Data dengan ID pemesanan $id_pemesanan telah berhasil di update');document.location='halaman_pemesanan.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
