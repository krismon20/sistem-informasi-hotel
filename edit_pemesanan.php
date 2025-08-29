<html>
    <head>
        <title>Update Data Pemesanan</title>
    </head>
    <body align="center">
        <h1>Update Data Pemesanan</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_pemesanan = $_GET['id_pemesanan'];
            $sql = "SELECT * FROM pemesanan WHERE id_pemesanan = '$id_pemesanan'";
            $query  = mysqli_query($conn, $sql);
            $row   = mysqli_fetch_array($query);

            // function to set active radio button if needed (not used in this case)
            function active_radio_button($value,$input){
                // if value from radio equals the input
                $result =  $value==$input?'checked':'';
                return $result;
            }
        ?>

        <form name="fpemesanan" action="update_pemesanan.php" method="post">
            <input type="hidden" name="id_pemesanan" value="<?php echo $id_pemesanan; ?>" />
            <table align="center">
                <tr>
                    <td>ID Pemesanan</td>
                    <td>: <input name="id_pemesanan" size="10" value="<?php echo htmlspecialchars($row['id_pemesanan']); ?>" readonly></td>
                </tr>
                <tr>
                    <td>Tanggal Check-in</td>
                    <td>: <input type="date" name="tanggal_checkin" value="<?php echo htmlspecialchars($row['tanggal_checkin']); ?>"></td>
                </tr>
                <tr>
                    <td>Tanggal Check-out</td>
                    <td>: <input type="date" name="tanggal_checkout" value="<?php echo htmlspecialchars($row['tanggal_checkout']); ?>"></td>
                </tr>
                <tr>
                    <td>Tipe Tamu</td>
                    <td>: <input name="tipe_tamu" size="20" value="<?php echo htmlspecialchars($row['tipe_tamu']); ?>"></td>
                </tr>
                <tr>
                    <td>Jumlah Kamar</td>
                    <td>: <input name="jmlh_kamar" size="11" value="<?php echo htmlspecialchars($row['jmlh_kamar']); ?>"></td>
                </tr>
                <tr>
                    <td>Jumlah Tamu</td>
                    <td>: <input name="jmlh_tamu" size="11" value="<?php echo htmlspecialchars($row['jmlh_tamu']); ?>"></td>
                </tr>
                <tr>
                    <td>ID Pegawai</td>
                    <td>: <input name="id_pegawai" size="10" value="<?php echo htmlspecialchars($row['id_pegawai']); ?>"></td>
                </tr>
                <tr>
                    <td>ID Customer</td>
                    <td>: <input name="id_customer" size="10" value="<?php echo htmlspecialchars($row['id_customer']); ?>"></td>
                </tr>
                <tr>
                    <td>ID Kamar</td>
                    <td>: <input name="id_kamar" size="10" value="<?php echo htmlspecialchars($row['id_kamar']); ?>"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Update">
                <input type="reset" value="Reset">
                <a href="halaman_pemesanan.php">Batal</a>
        </form>
    </body>
</html>
