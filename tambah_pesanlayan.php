<html>
    <head>
        <title>Input Data Layanan</title>
    </head>
    <?php
        require ("pesanlayanfunction.php"); // Update this to the correct function file if needed
    ?>
    <body align="center">
        <h1>Input Data Layanan</h1>
        <hr>
        <form name="flayanan" action="simpan_pesanlayan.php" method="post">
            <table align="center">
                <tr>
                    <td>ID Layanan</td>
                    <td>: <input name="id_layanan" size="10"></td>
                </tr>
                <tr>
                    <td>Tanggal Layanan</td>
                    <td>: <input type="date" name="tanggal_layanan"></td>
                </tr>
                <tr>
                    <td>Jumlah</td>
                    <td>: <input name="jumlah" size="11"></td>
                </tr>
                <tr>
                    <td>ID Pemesanan</td>
                    <td>: <input name="id_pemesanan" size="10"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Simpan">
                <input type="reset" value="Reset">
        </form>
    </body>
</html>
