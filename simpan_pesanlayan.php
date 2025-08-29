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
    $tanggal_layanan = isset($_POST['tanggal_layanan']) ? mysqli_real_escape_string($conn, $_POST['tanggal_layanan']) : '';
    $jumlah = isset($_POST['jumlah']) ? mysqli_real_escape_string($conn, $_POST['jumlah']) : '';
    $id_pemesanan = isset($_POST['id_pemesanan']) ? mysqli_real_escape_string($conn, $_POST['id_pemesanan']) : '';

    echo "<tr><td>ID Layanan<td>$id_layanan";
    echo "<tr><td>Tanggal Layanan<td>$tanggal_layanan";
    echo "<tr><td>Jumlah<td>$jumlah";
    echo "<tr><td>ID Pemesanan<td>$id_pemesanan";
    echo "</table>";
    echo "<hr width=320>";

    if($id_layanan != '' && $tanggal_layanan != '' && $jumlah != '' && $id_pemesanan != '') {
        // Check if the id_layanan already exists
        $check_sql = "SELECT id_layanan FROM pemesanan_layanan WHERE id_layanan='$id_layanan'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo "Error: ID Layanan already exists.";
        } else {
            $sql = "INSERT INTO pemesanan_layanan (id_layanan, tanggal_layanan, jumlah, id_pemesanan) 
                    VALUES ('$id_layanan', '$tanggal_layanan', '$jumlah', '$id_pemesanan')";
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
    <a href="halaman_pesanlayan.php">View Tabel Layanan</a>
</html>
