<html>
    <title>Informasi Data Kamar</title>
    <center>
    <font size=6>
        Informasi Data Kamar
    </font>
    <hr width=320>
    <table>
    <?php
    require ("koneksidb.php");

    $id_kamar = isset($_POST['id_kamar']) ? mysqli_real_escape_string($conn, $_POST['id_kamar']) : '';
    $tipe_kamar = isset($_POST['tipe_kamar']) ? mysqli_real_escape_string($conn, $_POST['tipe_kamar']) : '';
    $nomor_kamar = isset($_POST['nomor_kamar']) ? mysqli_real_escape_string($conn, $_POST['nomor_kamar']) : '';
    $harga = isset($_POST['harga']) ? mysqli_real_escape_string($conn, $_POST['harga']) : '';
    $status_kamar = isset($_POST['status_kamar']) ? mysqli_real_escape_string($conn, $_POST['status_kamar']) : '';
    $informasi_kamar = isset($_POST['informasi_kamar']) ? mysqli_real_escape_string($conn, $_POST['informasi_kamar']) : '';
    $id_hotel = isset($_POST['id_hotel']) ? mysqli_real_escape_string($conn, $_POST['id_hotel']) : '';

    echo "<tr><td>ID Kamar<td>$id_kamar";
    echo "<tr><td>Tipe Kamar<td>$tipe_kamar";
    echo "<tr><td>Nomor Kamar<td>$nomor_kamar";
    echo "<tr><td>Harga<td>$harga";
    echo "<tr><td>Status Kamar<td>$status_kamar";
    echo "<tr><td>Informasi Kamar<td>$informasi_kamar";
    echo "<tr><td>ID Hotel<td>$id_hotel";
    echo "</table>";
    echo "<hr width=320>";

    if($id_kamar != '' && $tipe_kamar != '' && $nomor_kamar != '' && $harga != '' && $status_kamar != '' && $informasi_kamar != '' && $id_hotel != '') {
        // Check if the id_kamar already exists
        $check_sql = "SELECT id_kamar FROM kamar WHERE id_kamar='$id_kamar'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo "Error: ID Kamar already exists.";
        } else {
            $sql = "INSERT INTO kamar (id_kamar, tipe_kamar, nomor_kamar, harga, status_kamar, informasi_kamar, id_hotel) 
                    VALUES ('$id_kamar', '$tipe_kamar', '$nomor_kamar', '$harga', '$status_kamar', '$informasi_kamar', '$id_hotel')";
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
    <a href="halaman_kamar.php">View Tabel Kamar</a>
</html>
