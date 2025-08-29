<html>
    <head>
        <title>Input Data Akun</title>
    </head>
    <?php
        require ("akunfunction.php");
    ?>
    <body align="center">
        <h1>Input Data Akun</h1>
        <hr>
        <form name="fakun" action="simpan.php" method="post">
            <table align="center">
                <tr>
                    <td>ID Akun</td>
                    <td>: <input name="id_akun" size="10"></td>
                </tr>
                <tr>
                    <td>Tipe Akun</td>
                    <td>: <input name="tipe_akun" size="20"></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td>: <input name="username" size="30"></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td>: <input name="password" size="30"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Simpan">
                <input type="reset" value="Reset">
        </form>
    </body>
</html>
