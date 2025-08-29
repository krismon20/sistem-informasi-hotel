<html>
    <head>
        <title>Update Data Layanan</title>
    </head>
    <body align="center">
        <h1>Update Data Layanan</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_layanan = $_GET['id_layanan'];
            $sql = "SELECT * FROM pemesanan_layanan WHERE id_layanan = '$id_layanan'";
            $query  = mysqli_query($conn, $sql);
            $row   = mysqli_fetch_array($query);

            // function to set active radio button if needed (not used in this case)
            function active_radio_button($value, $input) {
                // if value from radio equals the input
                $result = $value == $input ? 'checked' : '';
                return $result;
            }
        ?>

        <form name="flayanan" action="update_pesanlayan.php" method="post">
            <input type="hidden" name="id_layanan" value="<?php echo $id_layanan; ?>" />
            <table align="center">
                <tr>
                    <td>ID Layanan</td>
                    <td>: <input name="id_layanan" size="10" value="<?php echo htmlspecialchars($row['id_layanan']); ?>" readonly></td>
                </tr>
                <tr>
                    <td>Tanggal Layanan</td>
                    <td>: <input type="date" name="tanggal_layanan" value="<?php echo htmlspecialchars($row['tanggal_layanan']); ?>"></td>
                </tr>
                <tr>
                    <td>Jumlah</td>
                    <td>: <input name="jumlah" size="11" value="<?php echo htmlspecialchars($row['jumlah']); ?>"></td>
                </tr>
                <tr>
                    <td>ID Pemesanan</td>
                    <td>: <input name="id_pemesanan" size="10" value="<?php echo htmlspecialchars($row['id_pemesanan']); ?>"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Update">
                <input type="reset" value="Reset">
                <a href="halaman_pesanlayan.php">Batal</a>
        </form>
    </body>
</html>
