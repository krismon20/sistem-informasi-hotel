<html>
    <title>Informasi Data Layanan</title>
    <center>
    <font size=6>
        Informasi Data Layanan
    </font>
    <hr width=320>
    <table>
    <?php
    require ("koneksidb.php");

    $id_layanan = isset($_POST['id_layanan']) ? mysqli_real_escape_string($conn, $_POST['id_layanan']) : '';
    $nama_layanan = isset($_POST['nama_layanan']) ? mysqli_real_escape_string($conn, $_POST['nama_layanan']) : '';
    $harga = isset($_POST['harga']) ? mysqli_real_escape_string($conn, $_POST['harga']) : '';
    $deskripsi = isset($_POST['deskripsi']) ? mysqli_real_escape_string($conn, $_POST['deskripsi']) : '';
    $id_hotel = isset($_POST['id_hotel']) ? mysqli_real_escape_string($conn, $_POST['id_hotel']) : '';

    echo "<tr><td>ID Layanan<td>$id_layanan";
    echo "<tr><td>Nama Layanan<td>$nama_layanan";
    echo "<tr><td>Harga<td>$harga";
    echo "<tr><td>Deskripsi<td>$deskripsi";
    echo "<tr><td>ID Hotel<td>$id_hotel";
    echo "</table>";
    echo "<hr width=320>";

    if($id_layanan != '' && $nama_layanan != '' && $harga != '' && $deskripsi != '' && $id_hotel != '') {
        // Check if the id_layanan already exists
        $check_sql = "SELECT id_layanan FROM layanan WHERE id_layanan='$id_layanan'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo "Error: ID Layanan already exists.";
        } else {
            $sql = "INSERT INTO layanan (id_layanan, nama_layanan, harga, deskripsi, id_hotel) 
                    VALUES ('$id_layanan', '$nama_layanan', '$harga', '$deskripsi', '$id_hotel')";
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
    <a href="halaman_layanan.php">View Tabel Layanan</a>
</html>
