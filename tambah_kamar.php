<html>
    <head>
        <title>Input Data Kamar</title>
    </head>
    <?php
        require ("kamarfunction.php"); // Update this to the correct function file if needed
    ?>
    <body align="center">
        <h1>Input Data Kamar</h1>
        <hr>
        <form name="fkamar" action="simpan_kamar.php" method="post">
            <table align="center">
                <tr>
                    <td>ID Kamar</td>
                    <td>: <input name="id_kamar" size="10"></td>
                </tr>
                <tr>
                    <td>Tipe Kamar</td>
                    <td>: <input name="tipe_kamar" size="30"></td>
                </tr>
                <tr>
                    <td>Nomor Kamar</td>
                    <td>: <input name="nomor_kamar" size="10"></td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td>: <input name="harga" size="11"></td>
                </tr>
                <tr>
                    <td>Status Kamar</td>
                    <td>: <input name="status_kamar" size="15"></td>
                </tr>
                <tr>
                    <td>Informasi Kamar</td>
                    <td>: <textarea name="informasi_kamar" rows="4" cols="50"></textarea></td>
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
