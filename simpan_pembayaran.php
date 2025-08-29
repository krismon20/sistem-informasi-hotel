<html>
    <title>Informasi Data Pembayaran</title>
    <center>
    <font size=6>
        Informasi Data Pembayaran
    </font>
    <hr width=320>
    <table>
    <?php
    require ("koneksidb.php");

    $id_pembayaran = isset($_POST['id_pembayaran']) ? mysqli_real_escape_string($conn, $_POST['id_pembayaran']) : '';
    $metode_pembayaran = isset($_POST['metode_pembayaran']) ? mysqli_real_escape_string($conn, $_POST['metode_pembayaran']) : '';
    $tanggal_pembayaran = isset($_POST['tanggal_pembayaran']) ? mysqli_real_escape_string($conn, $_POST['tanggal_pembayaran']) : '';
    $jmlh_pembayaran = isset($_POST['jmlh_pembayaran']) ? mysqli_real_escape_string($conn, $_POST['jmlh_pembayaran']) : '';
    $status_pembayaran = isset($_POST['status_pembayaran']) ? mysqli_real_escape_string($conn, $_POST['status_pembayaran']) : '';
    $id_pemesanan = isset($_POST['id_pemesanan']) ? mysqli_real_escape_string($conn, $_POST['id_pemesanan']) : '';

    echo "<tr><td>ID Pembayaran<td>$id_pembayaran";
    echo "<tr><td>Metode Pembayaran<td>$metode_pembayaran";
    echo "<tr><td>Tanggal Pembayaran<td>$tanggal_pembayaran";
    echo "<tr><td>Jumlah Pembayaran<td>$jmlh_pembayaran";
    echo "<tr><td>Status Pembayaran<td>$status_pembayaran";
    echo "<tr><td>ID Pemesanan<td>$id_pemesanan";
    echo "</table>";
    echo "<hr width=320>";

    if($id_pembayaran != '' && $metode_pembayaran != '' && $tanggal_pembayaran != '' && $jmlh_pembayaran != '' && $status_pembayaran != '' && $id_pemesanan != '') {
        // Check if the id_pembayaran already exists
        $check_sql = "SELECT id_pembayaran FROM pembayaran WHERE id_pembayaran='$id_pembayaran'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo "Error: ID Pembayaran already exists.";
        } else {
            $sql = "INSERT INTO pembayaran (id_pembayaran, metode_pembayaran, tanggal_pembayaran, jmlh_pembayaran, status_pembayaran, id_pemesanan) 
                    VALUES ('$id_pembayaran', '$metode_pembayaran', '$tanggal_pembayaran', '$jmlh_pembayaran', '$status_pembayaran', '$id_pemesanan')";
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
    <a href="halaman_pembayaran.php">View Tabel Pembayaran</a>
</html>
