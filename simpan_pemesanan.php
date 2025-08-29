<html>
    <title>Informasi Data Pemesanan</title>
    <center>
    <font size=6>
        Informasi Data Pemesanan
    </font>
    <hr width=320>
    <table>
    <?php
    require ("koneksidb.php");

    $id_pemesanan = isset($_POST['id_pemesanan']) ? mysqli_real_escape_string($conn, $_POST['id_pemesanan']) : '';
    $tanggal_checkin = isset($_POST['tanggal_checkin']) ? mysqli_real_escape_string($conn, $_POST['tanggal_checkin']) : '';
    $tanggal_checkout = isset($_POST['tanggal_checkout']) ? mysqli_real_escape_string($conn, $_POST['tanggal_checkout']) : '';
    $tipe_tamu = isset($_POST['tipe_tamu']) ? mysqli_real_escape_string($conn, $_POST['tipe_tamu']) : '';
    $jmlh_kamar = isset($_POST['jmlh_kamar']) ? mysqli_real_escape_string($conn, $_POST['jmlh_kamar']) : '';
    $jmlh_tamu = isset($_POST['jmlh_tamu']) ? mysqli_real_escape_string($conn, $_POST['jmlh_tamu']) : '';
    $id_pegawai = isset($_POST['id_pegawai']) ? mysqli_real_escape_string($conn, $_POST['id_pegawai']) : '';
    $id_customer = isset($_POST['id_customer']) ? mysqli_real_escape_string($conn, $_POST['id_customer']) : '';
    $id_kamar = isset($_POST['id_kamar']) ? mysqli_real_escape_string($conn, $_POST['id_kamar']) : '';

    echo "<tr><td>ID Pemesanan<td>$id_pemesanan";
    echo "<tr><td>Tanggal Check-in<td>$tanggal_checkin";
    echo "<tr><td>Tanggal Check-out<td>$tanggal_checkout";
    echo "<tr><td>Tipe Tamu<td>$tipe_tamu";
    echo "<tr><td>Jumlah Kamar<td>$jmlh_kamar";
    echo "<tr><td>Jumlah Tamu<td>$jmlh_tamu";
    echo "<tr><td>ID Pegawai<td>$id_pegawai";
    echo "<tr><td>ID Customer<td>$id_customer";
    echo "<tr><td>ID Kamar<td>$id_kamar";
    echo "</table>";
    echo "<hr width=320>";

    if($id_pemesanan != '' && $tanggal_checkin != '' && $tanggal_checkout != '' && $tipe_tamu != '' && $jmlh_kamar != '' && $jmlh_tamu != '' && $id_pegawai != '' && $id_customer != '' && $id_kamar != '') {
        // Check if the id_pemesanan already exists
        $check_sql = "SELECT id_pemesanan FROM pemesanan WHERE id_pemesanan='$id_pemesanan'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo "Error: ID Pemesanan already exists.";
        } else {
            $sql = "INSERT INTO pemesanan (id_pemesanan, tanggal_checkin, tanggal_checkout, tipe_tamu, jmlh_kamar, jmlh_tamu, id_pegawai, id_customer, id_kamar) 
                    VALUES ('$id_pemesanan', '$tanggal_checkin', '$tanggal_checkout', '$tipe_tamu', '$jmlh_kamar', '$jmlh_tamu', '$id_pegawai', '$id_customer', '$id_kamar')";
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
    <a href="halaman_pemesanan.php">View Tabel Pemesanan</a>
</html>
