<html>
    <head>
        <title>Input Data Hotel</title>
    </head>
    <?php
        require ("hotelfunction.php"); // Update this to the correct function file if needed
    ?>
    <body align="center">
        <h1>Input Data Hotel</h1>
        <hr>
        <form name="fhotel" action="simpan_hotel.php" method="post">
            <table align="center">
                <tr>
                    <td>ID Hotel</td>
                    <td>: <input name="id_hotel" size="10"></td>
                </tr>
                <tr>
                    <td>Nama Hotel</td>
                    <td>: <input name="nama_hotel" size="50"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <input name="alamat" size="100"></td>
                </tr>
                <tr>
                    <td>Fasilitas</td>
                    <td>: <input name="fasilitas" size="100"></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: <input name="email" size="50"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Simpan">
                <input type="reset" value="Reset">
        </form>
    </body>
</html>
