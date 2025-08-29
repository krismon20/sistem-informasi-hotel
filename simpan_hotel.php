<html>
    <title>Informasi Data Hotel</title>
    <center>
    <font size=6>
        Informasi Data Hotel
    </font>
    <hr width=320>
    <table>
    <?php
    require ("koneksidb.php");

    $id_hotel = isset($_POST['id_hotel']) ? mysqli_real_escape_string($conn, $_POST['id_hotel']) : '';
    $nama_hotel = isset($_POST['nama_hotel']) ? mysqli_real_escape_string($conn, $_POST['nama_hotel']) : '';
    $alamat = isset($_POST['alamat']) ? mysqli_real_escape_string($conn, $_POST['alamat']) : '';
    $fasilitas = isset($_POST['fasilitas']) ? mysqli_real_escape_string($conn, $_POST['fasilitas']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';

    echo "<tr><td>ID Hotel<td>$id_hotel";
    echo "<tr><td>Nama Hotel<td>$nama_hotel";
    echo "<tr><td>Alamat<td>$alamat";
    echo "<tr><td>Fasilitas<td>$fasilitas";
    echo "<tr><td>Email<td>$email";
    echo "</table>";
    echo "<hr width=320>";

    if($id_hotel != '' && $nama_hotel != '' && $alamat != '' && $fasilitas != '' && $email != '') {
        // Check if the id_hotel already exists
        $check_sql = "SELECT id_hotel FROM hotel WHERE id_hotel='$id_hotel'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo "Error: ID Hotel already exists.";
        } else {
            $sql = "INSERT INTO hotel (id_hotel, nama_hotel, alamat, fasilitas, email) 
                    VALUES ('$id_hotel', '$nama_hotel', '$alamat', '$fasilitas', '$email')";
            $hasil = mysqli_query($conn, $sql);
            if ($hasil) {
                echo "Data telah ditambahkan";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    } else {
        echo "Semua field harus diisi.";
    }
    ?>
    <br/>
    <a href="halamanhotel.php">View Tabel Hotel</a>
</html>
