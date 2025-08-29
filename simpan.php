<html>
    <title>Informasi Data Akun</title>
    <center>
    <font size=6>
        Informasi Data Akun
    </font>
    <hr width=320>
    <table>
    <?php
    require ("koneksidb.php");
    $id_akun = $_POST['id_akun'];
    $tipe_akun = $_POST['tipe_akun'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    echo "<tr><td>ID Akun<td>$id_akun";
    echo "<tr><td>Tipe Akun<td>$tipe_akun";
    echo "<tr><td>Username<td>$username";
    echo "<tr><td>Password<td>$password";
    echo "</table>";
    echo "<hr width=320>";
    if($id_akun != '')
        {
            $sql = "INSERT INTO akun (id_akun, tipe_akun, username, password) VALUES ('$id_akun', '$tipe_akun', '$username', '$password')";
            $hasil = mysqli_query($conn, $sql);
            if ($hasil) {
                echo "Data telah ditambahkan";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
        else
        {
            echo "ID Akun Tidak Boleh Kosong";
        }
    ?>
    <br/>
    <a href="halamanutamadb.php">View Tabel Akun</a>
</html>
