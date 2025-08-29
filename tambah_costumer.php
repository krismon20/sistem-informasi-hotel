<html>
    <head>
        <title>Input Data Customer</title>
    </head>
    <?php
        require ("costumerfungtion.php");
    ?>
    <body align="center">
        <h1>Input Data Customer</h1>
        <hr>
        <form name="fcustomer" action="simpan_cos.php" method="post">
            <table align="center">
                <tr>
                    <td>ID Customer</td>
                    <td>: <input name="id_customer" size="10"></td>
                </tr>
                <tr>
                    <td>Nama Customer</td>
                    <td>: <input name="nama_customer" size="50"></td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>: <input type="date" name="tanggal_lahir"></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>: 
                        <input type="radio" name="jenis_kelamin" value="L">Laki-laki
                        <input type="radio" name="jenis_kelamin" value="P">Perempuan
                    </td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <input name="alamat" size="100"></td>
                </tr>
                <tr>
                    <td>Kebangsaan</td>
                    <td>: <input name="kebangsaan" size="30"></td>
                </tr>
                <tr>
                    <td>No Telepon</td>
                    <td>: <input name="no_telepon" size="15"></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: <input name="email" size="50"></td>
                </tr>
                <tr>
                    <td>ID Akun</td>
                    <td>: <input name="id_akun" size="10"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Simpan">
                <input type="reset" value="Reset">
        </form>
    </body>
</html>
