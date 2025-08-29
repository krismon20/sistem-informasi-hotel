<?php

function simpanhotel() {
    require ("koneksidb.php");
    
    // Collecting POST data and escaping it to prevent SQL injection
    $id_hotel = isset($_POST['id_hotel']) ? mysqli_real_escape_string($conn, $_POST['id_hotel']) : '';
    $nama_hotel = isset($_POST['nama_hotel']) ? mysqli_real_escape_string($conn, $_POST['nama_hotel']) : '';
    $alamat = isset($_POST['alamat']) ? mysqli_real_escape_string($conn, $_POST['alamat']) : '';
    $fasilitas = isset($_POST['fasilitas']) ? mysqli_real_escape_string($conn, $_POST['fasilitas']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';

    if($id_hotel != '') {
        // Check if id_hotel already exists to prevent duplicate entries
        $check_sql = "SELECT id_hotel FROM hotel WHERE id_hotel='$id_hotel'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo "Error: ID Hotel already exists.";
        } else {
            $sql = "INSERT INTO hotel (id_hotel, nama_hotel, alamat, fasilitas, email) VALUES ('$id_hotel', '$nama_hotel', '$alamat', '$fasilitas', '$email')";
            $hasil = mysqli_query($conn, $sql);
            if ($hasil) {
                echo "Data telah ditambahkan";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    } else {
        echo "ID Hotel Tidak Boleh Kosong";
    }
}

function updatehotel($id) {
    require 'koneksidb.php';
    
    // Collecting POST data and escaping it to prevent SQL injection
    $id_hotel = isset($_POST['id_hotel']) ? mysqli_real_escape_string($conn, $_POST['id_hotel']) : '';
    $nama_hotel = isset($_POST['nama_hotel']) ? mysqli_real_escape_string($conn, $_POST['nama_hotel']) : '';
    $alamat = isset($_POST['alamat']) ? mysqli_real_escape_string($conn, $_POST['alamat']) : '';
    $fasilitas = isset($_POST['fasilitas']) ? mysqli_real_escape_string($conn, $_POST['fasilitas']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';

    if ($id_hotel != '') {
        // Check if the provided ID exists before updating
        $check_sql = "SELECT id_hotel FROM hotel WHERE id_hotel='$id_hotel'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            // query SQL for updating data
            $sql = "UPDATE hotel SET nama_hotel='$nama_hotel', alamat='$alamat', fasilitas='$fasilitas', email='$email' WHERE id_hotel='$id_hotel'";
            $hasil = mysqli_query($conn, $sql);

            if ($hasil) {
                echo "<script type='text/javascript'>alert('Data dengan ID Hotel $id_hotel telah berhasil di update');document.location='halamanutamadb.php';</script>";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        } else {
            echo "Error: ID Hotel does not exist.";
        }
    } else {
        echo "ID Hotel Tidak Boleh Kosong";
    }
}
?>
