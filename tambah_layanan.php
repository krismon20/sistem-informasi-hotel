<html>
    <head>
        <title>Input Data Layanan</title>
    </head>
    <?php
        require ("layananfunction.php"); // Update this to the correct function file if needed
    ?>
    <body align="center">
        <h1>Input Data Layanan</h1>
        <hr>
        <form name="flayanan" action="simpan_layanan.php" method="post">
            <table align="center">
                <tr>
                    <td>ID Layanan</td>
                    <td>: <input name="id_layanan" size="10"></td>
                </tr>
                <tr>
                    <td>Nama Layanan</td>
                    <td>: <input name="nama_layanan" size="50"></td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td>: <input name="harga" size="11"></td>
                </tr>
                <tr>
                    <td>Deskripsi</td>
                    <td>: <textarea name="deskripsi" rows="4" cols="50"></textarea></td>
                </tr>
                <tr>
                    <td>ID Hotel</td>
                    <td>: <input name="id_hotel" size="10"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Simpan">
                <input type="reset" value="Reset">
        </form>
    </body>
</html>
