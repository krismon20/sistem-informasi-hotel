<html>
    <head>
        <title>Input Data Pembayaran</title>
    </head>
    <?php
        require ("pembayaranfunction.php"); // Update this to the correct function file if needed
    ?>
    <body align="center">
        <h1>Input Data Pembayaran</h1>
        <hr>
        <form name="fpembayaran" action="simpan_pembayaran.php" method="post">
            <table align="center">
                <tr>
                    <td>ID Pembayaran</td>
                    <td>: <input name="id_pembayaran" size="10"></td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td>: <input name="metode_pembayaran" size="20"></td>
                </tr>
                <tr>
                    <td>Tanggal Pembayaran</td>
                    <td>: <input type="date" name="tanggal_pembayaran"></td>
                </tr>
                <tr>
                    <td>Jumlah Pembayaran</td>
                    <td>: <input name="jmlh_pembayaran" size="11"></td>
                </tr>
                <tr>
                    <td>Status Pembayaran</td>
                    <td>: <input name="status_pembayaran" size="20"></td>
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
