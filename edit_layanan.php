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
            $sql = "SELECT * FROM layanan WHERE id_layanan = '$id_layanan'";
            $query  = mysqli_query($conn, $sql);
            $row   = mysqli_fetch_array($query);

            // function to set active radio button if needed (not used in this case)
            function active_radio_button($value,$input){
                // if value from radio equals the input
                $result =  $value==$input?'checked':'';
                return $result;
            }
        ?>

        <form name="flayanan" action="update_layanan.php" method="post">
            <input type="hidden" name="id_layanan" value="<?php echo $id_layanan; ?>" />
            <table align="center">
                <tr>
                    <td>ID Layanan</td>
                    <td>: <input name="id_layanan" size="10" value="<?php echo htmlspecialchars($row['id_layanan']); ?>"></td>
                </tr>
                <tr>
                    <td>Nama Layanan</td>
                    <td>: <input name="nama_layanan" size="50" value="<?php echo htmlspecialchars($row['nama_layanan']); ?>" /></td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td>: <input name="harga" size="11" value="<?php echo htmlspecialchars($row['harga']); ?>"></td>
                </tr>
                <tr>
                    <td>Deskripsi</td>
                    <td>: <textarea name="deskripsi" rows="4" cols="50"><?php echo htmlspecialchars($row['deskripsi']); ?></textarea></td>
                </tr>
                <tr>
                    <td>ID Hotel</td>
                    <td>: <input name="id_hotel" size="10" value="<?php echo htmlspecialchars($row['id_hotel']); ?>"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Update">
                <input type="reset" value="Reset">
                <a href="halaman_layanan.php">Batal</a>
        </form>
    </body>
</html>
