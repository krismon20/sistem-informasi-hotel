<?php

function simpankamar() {
    require ("koneksidb.php");
    
    // Collecting POST data and escaping it to prevent SQL injection
    $id_kamar = isset($_POST['id_kamar']) ? mysqli_real_escape_string($conn, $_POST['id_kamar']) : '';
    $tipe_kamar = isset($_POST['tipe_kamar']) ? mysqli_real_escape_string($conn, $_POST['tipe_kamar']) : '';
    $nomor_kamar = isset($_POST['nomor_kamar']) ? mysqli_real_escape_string($conn, $_POST['nomor_kamar']) : '';
    $harga = isset($_POST['harga']) ? mysqli_real_escape_string($conn, $_POST['harga']) : '';
    $status_kamar = isset($_POST['status_kamar']) ? mysqli_real_escape_string($conn, $_POST['status_kamar']) : '';
    $informasi_kamar = isset($_POST['informasi_kamar']) ? mysqli_real_escape_string($conn, $_POST['informasi_kamar']) : '';
    $id_hotel = isset($_POST['id_hotel']) ? mysqli_real_escape_string($conn, $_POST['id_hotel']) : '';

    if($id_kamar != '') {
        // Check if id_kamar already exists to prevent duplicate entries
        $check_sql = "SELECT id_kamar FROM kamar WHERE id_kamar='$id_kamar'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo "Error: ID Kamar already exists.";
        } else {
            $sql = "INSERT INTO kamar (id_kamar, tipe_kamar, nomor_kamar, harga, status_kamar, informasi_kamar, id_hotel) VALUES ('$id_kamar', '$tipe_kamar', '$nomor_kamar', '$harga', '$status_kamar', '$informasi_kamar', '$id_hotel')";
            $hasil = mysqli_query($conn, $sql);
            if ($hasil) {
                echo "Data telah ditambahkan";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    } else {
        echo "ID Kamar Tidak Boleh Kosong";
    }
}

function updatekamar($id) {
    require 'koneksidb.php';
    
    // Collecting POST data and escaping it to prevent SQL injection
    $id_kamar = isset($_POST['id_kamar']) ? mysqli_real_escape_string($conn, $_POST['id_kamar']) : '';
    $tipe_kamar = isset($_POST['tipe_kamar']) ? mysqli_real_escape_string($conn, $_POST['tipe_kamar']) : '';
    $nomor_kamar = isset($_POST['nomor_kamar']) ? mysqli_real_escape_string($conn, $_POST['nomor_kamar']) : '';
    $harga = isset($_POST['harga']) ? mysqli_real_escape_string($conn, $_POST['harga']) : '';
    $status_kamar = isset($_POST['status_kamar']) ? mysqli_real_escape_string($conn, $_POST['status_kamar']) : '';
    $informasi_kamar = isset($_POST['informasi_kamar']) ? mysqli_real_escape_string($conn, $_POST['informasi_kamar']) : '';
    $id_hotel = isset($_POST['id_hotel']) ? mysqli_real_escape_string($conn, $_POST['id_hotel']) : '';

    if ($id_kamar != '') {
        // Check if the provided ID exists before updating
        $check_sql = "SELECT id_kamar FROM kamar WHERE id_kamar='$id_kamar'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            // query SQL for updating data
            $sql = "UPDATE kamar SET tipe_kamar='$tipe_kamar', nomor_kamar='$nomor_kamar', harga='$harga', status_kamar='$status_kamar', informasi_kamar='$informasi_kamar', id_hotel='$id_hotel' WHERE id_kamar='$id_kamar'";
            $hasil = mysqli_query($conn, $sql);

            if ($hasil) {
                echo "<script type='text/javascript'>alert('Data dengan ID Kamar $id_kamar telah berhasil di update');document.location='halaman_kamar.php';</script>";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        } else {
            echo "Error: ID Kamar does not exist.";
        }
    } else {
        echo "ID Kamar Tidak Boleh Kosong";
    }
}
?>
