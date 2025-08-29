<html>
    <head>
        <title>Update Data Kamar</title>
    </head>
    <body align="center">
        <h1>Update Data Kamar</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_kamar = $_GET['id_kamar'];
            $sql = "SELECT * FROM kamar WHERE id_kamar = '$id_kamar'";
            $query  = mysqli_query($conn, $sql);
            $row   = mysqli_fetch_array($query);

            // function to set active radio button if needed (not used in this case)
            function active_radio_button($value,$input){
                // if value from radio equals the input
                $result =  $value==$input?'checked':'';
                return $result;
            }
        ?>

        <form name="fkamar" action="update_kamar.php" method="post">
            <input type="hidden" name="id_kamar" value="<?php echo $id_kamar; ?>" />
            <table align="center">
                <tr>
                    <td>ID Kamar</td>
                    <td>: <input name="id_kamar" size="10" value="<?php echo $row['id_kamar']; ?>"></td>
                </tr>
                <tr>
                    <td>Tipe Kamar</td>
                    <td>: <input name="tipe_kamar" size="30" value="<?php echo $row['tipe_kamar']; ?>" /></td>
                </tr>
                <tr>
                    <td>Nomor Kamar</td>
                    <td>: <input name="nomor_kamar" size="10" value="<?php echo $row['nomor_kamar']; ?>"></td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td>: <input name="harga" size="11" value="<?php echo $row['harga']; ?>"></td>
                </tr>
                <tr>
                    <td>Status Kamar</td>
                    <td>: <input name="status_kamar" size="15" value="<?php echo $row['status_kamar']; ?>"></td>
                </tr>
                <tr>
                    <td>Informasi Kamar</td>
                    <td>: <textarea name="informasi_kamar" rows="4" cols="50"><?php echo $row['informasi_kamar']; ?></textarea></td>
                </tr>
                <tr>
                    <td>ID Hotel</td>
                    <td>: <input name="id_hotel" size="10" value="<?php echo $row['id_hotel']; ?>"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Update">
                <input type="reset" value="Reset">
                <a href="halaman_kamar.php">Batal</a>
        </form>
    </body>
</html>
