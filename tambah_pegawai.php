<html>
    <head>
        <title>Input Data Pegawai</title>
    </head>
    <?php
        require ("pegawaifunction.php"); // Update this to the correct function file if needed
    ?>
    <body align="center">
        <h1>Input Data Pegawai</h1>
        <hr>
        <form name="fpegawai" action="simpan_pegawai.php" method="post">
            <table align="center">
                <tr>
                    <td>ID Pegawai</td>
                    <td>: <input name="id_pegawai" size="10"></td>
                </tr>
                <tr>
                    <td>Nama Pegawai</td>
                    <td>: <input name="nama_pegawai" size="50"></td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>: <input type="date" name="tanggal_lahir"></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>: <input name="jenis_kelamin" size="10"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <input name="alamat" size="100"></td>
                </tr>
                <tr>
                    <td>Posisi</td>
                    <td>: <input name="posisi" size="30"></td>
                </tr>
                <tr>
                    <td>No Telepon</td>
                    <td>: <input name="no_telepon" size="15"></td>
                </tr>
                <tr>
                    <td>ID Akun</td>
                    <td>: <input name="id_akun" size="10"></td>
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
