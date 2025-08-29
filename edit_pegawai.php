<html>
    <head>
        <title>Update Data Pegawai</title>
    </head>
    <body align="center">
        <h1>Update Data Pegawai</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_pegawai = $_GET['id_pegawai'];
            $sql = "SELECT * FROM pegawai WHERE id_pegawai = '$id_pegawai'";
            $query  = mysqli_query($conn, $sql);
            $row   = mysqli_fetch_array($query);

            // function to set active radio button if needed (not used in this case)
            function active_radio_button($value,$input){
                // if value from radio equals the input
                $result =  $value==$input?'checked':'';
                return $result;
            }
        ?>

        <form name="fpegawai" action="update_pegawai.php" method="post">
            <input type="hidden" name="id_pegawai" value="<?php echo $id_pegawai; ?>" />
            <table align="center">
                <tr>
                    <td>ID Pegawai</td>
                    <td>: <input name="id_pegawai" size="10" value="<?php echo htmlspecialchars($row['id_pegawai']); ?>"></td>
                </tr>
                <tr>
                    <td>Nama Pegawai</td>
                    <td>: <input name="nama_pegawai" size="50" value="<?php echo htmlspecialchars($row['nama_pegawai']); ?>" /></td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>: <input name="tanggal_lahir" size="10" value="<?php echo htmlspecialchars($row['tanggal_lahir']); ?>"></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>: <input name="jenis_kelamin" size="10" value="<?php echo htmlspecialchars($row['jenis_kelamin']); ?>"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <input name="alamat" size="100" value="<?php echo htmlspecialchars($row['alamat']); ?>"></td>
                </tr>
                <tr>
                    <td>Posisi</td>
                    <td>: <input name="posisi" size="30" value="<?php echo htmlspecialchars($row['posisi']); ?>"></td>
                </tr>
                <tr>
                    <td>No Telepon</td>
                    <td>: <input name="no_telepon" size="15" value="<?php echo htmlspecialchars($row['no_telepon']); ?>"></td>
                </tr>
                <tr>
                    <td>ID Akun</td>
                    <td>: <input name="id_akun" size="10" value="<?php echo htmlspecialchars($row['id_akun']); ?>"></td>
                </tr>
                <tr>
                    <td>ID Hotel</td>
                    <td>: <input name="id_hotel" size="10" value="<?php echo htmlspecialchars($row['id_hotel']); ?>"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Update">
                <input type="reset" value="Reset">
                <a href="halaman_pegawai.php">Batal</a>
        </form>
    </body>
</html>
