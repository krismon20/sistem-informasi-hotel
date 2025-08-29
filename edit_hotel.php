<html>
    <head>
        <title>Update Data Hotel</title>
    </head>
    <body align="center">
        <h1>Update Data Hotel</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_hotel = $_GET['id_hotel'];
            $sql = "SELECT * FROM hotel WHERE id_hotel = '$id_hotel'";
            $query  = mysqli_query($conn, $sql);
            $row   = mysqli_fetch_array($query);

            // function to set active radio button if needed (not used in this case)
            function active_radio_button($value,$input){
                // if value from radio equals the input
                $result =  $value==$input?'checked':'';
                return $result;
            }
        ?>

        <form name="fhotel" action="update_hotel.php" method="post">
            <input type="hidden" name="id_hotel" value="<?php echo $id_hotel; ?>" />
            <table align="center">
                <tr>
                    <td>ID Hotel</td>
                    <td>: <input name="id_hotel" size="10" value="<?php echo $row['id_hotel']; ?>"></td>
                </tr>
                <tr>
                    <td>Nama Hotel</td>
                    <td>: <input name="nama_hotel" size="50" value="<?php echo $row['nama_hotel']; ?>" /></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <input name="alamat" size="100" value="<?php echo $row['alamat']; ?>"></td>
                </tr>
                <tr>
                    <td>Fasilitas</td>
                    <td>: <input name="fasilitas" size="100" value="<?php echo $row['fasilitas']; ?>"></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: <input name="email" size="50" value="<?php echo $row['email']; ?>"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Update">
                <input type="reset" value="Reset">
                <a href="halamanhotel.php">Batal</a>
        </form>
    </body>
</html>
