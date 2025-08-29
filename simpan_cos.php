<html>
    <title>Informasi Data Customer</title>
    <center>
    <font size=6>
        Informasi Data Customer
    </font>
    <hr width=320>
    <table>
    <?php
    require ("koneksidb.php");

    $id_customer = isset($_POST['id_customer']) ? mysqli_real_escape_string($conn, $_POST['id_customer']) : '';
    $nama_customer = isset($_POST['nama_customer']) ? mysqli_real_escape_string($conn, $_POST['nama_customer']) : '';
    $tanggal_lahir = isset($_POST['tanggal_lahir']) ? mysqli_real_escape_string($conn, $_POST['tanggal_lahir']) : '';
    $jenis_kelamin = isset($_POST['jenis_kelamin']) ? mysqli_real_escape_string($conn, $_POST['jenis_kelamin']) : '';
    $alamat = isset($_POST['alamat']) ? mysqli_real_escape_string($conn, $_POST['alamat']) : '';
    $kebangsaan = isset($_POST['kebangsaan']) ? mysqli_real_escape_string($conn, $_POST['kebangsaan']) : '';
    $no_telepon = isset($_POST['no_telepon']) ? mysqli_real_escape_string($conn, $_POST['no_telepon']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $id_akun = isset($_POST['id_akun']) ? mysqli_real_escape_string($conn, $_POST['id_akun']) : '';

    echo "<tr><td>ID Customer<td>$id_customer";
    echo "<tr><td>Nama Customer<td>$nama_customer";
    echo "<tr><td>Tanggal Lahir<td>$tanggal_lahir";
    echo "<tr><td>Jenis Kelamin<td>$jenis_kelamin";
    echo "<tr><td>Alamat<td>$alamat";
    echo "<tr><td>Kebangsaan<td>$kebangsaan";
    echo "<tr><td>No Telepon<td>$no_telepon";
    echo "<tr><td>Email<td>$email";
    echo "<tr><td>ID Akun<td>$id_akun";
    echo "</table>";
    echo "<hr width=320>";

    if($id_customer != '' && $nama_customer != '' && $tanggal_lahir != '' && $jenis_kelamin != '' && $alamat != '' && $kebangsaan != '' && $no_telepon != '' && $email != '' && $id_akun != '') {
        // Check if the id_customer already exists
        $check_sql = "SELECT id_customer FROM customer WHERE id_customer='$id_customer'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo "Error: ID Customer already exists.";
        } else {
            $sql = "INSERT INTO customer (id_customer, nama_customer, tanggal_lahir, jenis_kelamin, alamat, kebangsaan, no_telepon, email, id_akun) 
                    VALUES ('$id_customer', '$nama_customer', '$tanggal_lahir', '$jenis_kelamin', '$alamat', '$kebangsaan', '$no_telepon', '$email', '$id_akun')";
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
    <a href="halamanutama_cos.php">View Tabel Customer</a>
</html>
