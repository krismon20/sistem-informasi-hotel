<html>
    <head>
        <title>Update Data Pembayaran</title>
    </head>
    <body align="center">
        <h1>Update Data Pembayaran</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_pembayaran = $_GET['id_pembayaran'];
            $sql = "SELECT * FROM pembayaran WHERE id_pembayaran = '$id_pembayaran'";
            $query  = mysqli_query($conn, $sql);
            $row   = mysqli_fetch_array($query);

            // function to set active radio button if needed (not used in this case)
            function active_radio_button($value,$input){
                // if value from radio equals the input
                $result =  $value==$input?'checked':'';
                return $result;
            }
        ?>

        <form name="fpembayaran" action="update_pembayaran.php" method="post">
            <input type="hidden" name="id_pembayaran" value="<?php echo $id_pembayaran; ?>" />
            <table align="center">
                <tr>
                    <td>ID Pembayaran</td>
                    <td>: <input name="id_pembayaran" size="10" value="<?php echo htmlspecialchars($row['id_pembayaran']); ?>" readonly></td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td>: <input name="metode_pembayaran" size="20" value="<?php echo htmlspecialchars($row['metode_pembayaran']); ?>" /></td>
                </tr>
                <tr>
                    <td>Tanggal Pembayaran</td>
                    <td>: <input name="tanggal_pembayaran" size="10" value="<?php echo htmlspecialchars($row['tanggal_pembayaran']); ?>"></td>
                </tr>
                <tr>
                    <td>Jumlah Pembayaran</td>
                    <td>: <input name="jmlh_pembayaran" size="11" value="<?php echo htmlspecialchars($row['jmlh_pembayaran']); ?>"></td>
                </tr>
                <tr>
                    <td>Status Pembayaran</td>
                    <td>: <input name="status_pembayaran" size="10" value="<?php echo htmlspecialchars($row['status_pembayaran']); ?>"></td>
                </tr>
                <tr>
                    <td>ID Pemesanan</td>
                    <td>: <input name="id_pemesanan" size="10" value="<?php echo htmlspecialchars($row['id_pemesanan']); ?>"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Update">
                <input type="reset" value="Reset">
                <a href="halaman_pembayaran.php">Batal</a>
        </form>
    </body>
</html>
