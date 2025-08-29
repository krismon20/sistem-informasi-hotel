<html>
    <title>Informasi Data Pegawai</title>
    <center>
    <font size=6>
        Informasi Data Pegawai
    </font>
    <hr width=320>
    <table>
    <?php
    require ("koneksidb.php");

    $id_pegawai = isset($_POST['id_pegawai']) ? mysqli_real_escape_string($conn, $_POST['id_pegawai']) : '';
    $nama_pegawai = isset($_POST['nama_pegawai']) ? mysqli_real_escape_string($conn, $_POST['nama_pegawai']) : '';
    $tanggal_lahir = isset($_POST['tanggal_lahir']) ? mysqli_real_escape_string($conn, $_POST['tanggal_lahir']) : '';
    $jenis_kelamin = isset($_POST['jenis_kelamin']) ? mysqli_real_escape_string($conn, $_POST['jenis_kelamin']) : '';
    $alamat = isset($_POST['alamat']) ? mysqli_real_escape_string($conn, $_POST['alamat']) : '';
    $posisi = isset($_POST['posisi']) ? mysqli_real_escape_string($conn, $_POST['posisi']) : '';
    $no_telepon = isset($_POST['no_telepon']) ? mysqli_real_escape_string($conn, $_POST['no_telepon']) : '';
    $id_akun = isset($_POST['id_akun']) ? mysqli_real_escape_string($conn, $_POST['id_akun']) : '';
    $id_hotel = isset($_POST['id_hotel']) ? mysqli_real_escape_string($conn, $_POST['id_hotel']) : '';

    echo "<tr><td>ID Pegawai<td>$id_pegawai";
    echo "<tr><td>Nama Pegawai<td>$nama_pegawai";
    echo "<tr><td>Tanggal Lahir<td>$tanggal_lahir";
    echo "<tr><td>Jenis Kelamin<td>$jenis_kelamin";
    echo "<tr><td>Alamat<td>$alamat";
    echo "<tr><td>Posisi<td>$posisi";
    echo "<tr><td>No Telepon<td>$no_telepon";
    echo "<tr><td>ID Akun<td>$id_akun";
    echo "<tr><td>ID Hotel<td>$id_hotel";
    echo "</table>";
    echo "<hr width=320>";

    if($id_pegawai != '' && $nama_pegawai != '' && $tanggal_lahir != '' && $jenis_kelamin != '' && $alamat != '' && $posisi != '' && $no_telepon != '' && $id_akun != '' && $id_hotel != '') {
        // Check if the id_pegawai already exists
        $check_sql = "SELECT id_pegawai FROM pegawai WHERE id_pegawai='$id_pegawai'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo "Error: ID Pegawai already exists.";
        } else {
            $sql = "INSERT INTO pegawai (id_pegawai, nama_pegawai, tanggal_lahir, jenis_kelamin, alamat, posisi, no_telepon, id_akun, id_hotel) 
                    VALUES ('$id_pegawai', '$nama_pegawai', '$tanggal_lahir', '$jenis_kelamin', '$alamat', '$posisi', '$no_telepon', '$id_akun', '$id_hotel')";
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
    <a href="halaman_pegawai.php">View Tabel Pegawai</a>
</html>
