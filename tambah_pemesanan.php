<html>
    <head>
        <title>Input Data Pemesanan</title>
    </head>
    <?php
        require ("pemesananfunction.php"); // Update this to the correct function file if needed
    ?>
    <body align="center">
        <h1>Input Data Pemesanan</h1>
        <hr>
        <form name="fpemesanan" action="simpan_pemesanan.php" method="post">
            <table align="center">
                <tr>
                    <td>ID Pemesanan</td>
                    <td>: <input name="id_pemesanan" size="10"></td>
                </tr>
                <tr>
                    <td>Tanggal Check-in</td>
                    <td>: <input type="date" name="tanggal_checkin"></td>
                </tr>
                <tr>
                    <td>Tanggal Check-out</td>
                    <td>: <input type="date" name="tanggal_checkout"></td>
                </tr>
                <tr>
                    <td>Tipe Tamu</td>
                    <td>: <input name="tipe_tamu" size="20"></td>
                </tr>
                <tr>
                    <td>Jumlah Kamar</td>
                    <td>: <input name="jmlh_kamar" size="11"></td>
                </tr>
                <tr>
                    <td>Jumlah Tamu</td>
                    <td>: <input name="jmlh_tamu" size="11"></td>
                </tr>
                <tr>
                    <td>ID Pegawai</td>
                    <td>: <input name="id_pegawai" size="10"></td>
                </tr>
                <tr>
                    <td>ID Customer</td>
                    <td>: <input name="id_customer" size="10"></td>
                </tr>
                <tr>
                    <td>ID Kamar</td>
                    <td>: <input name="id_kamar" size="10"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Simpan">
                <input type="reset" value="Reset">
        </form>
    </body>
</html>
