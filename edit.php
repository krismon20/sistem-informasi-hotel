<html>
    <head>
        <title>Update Data Akun</title>
    </head>
    <body align="center">
        <h1>Update Data Akun</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_akun = $_GET['id_akun'];
            $sql = "SELECT * FROM akun WHERE id_akun = '$id_akun'";
            $query  = mysqli_query($conn, $sql);
            $row   = mysqli_fetch_array($query);

            // membuat function untuk set aktif radio button
            function active_radio_button($value,$input){
                // apabila value dari radio sama dengan yang di input
                $result =  $value==$input?'checked':'';
                return $result;
            }
        ?>

        <form name="fakun" action="update.php" method="post">
            <input type="hidden" name="id_akun" value="<?php echo $id_akun; ?>" />
            <table align="center">
                <tr>
                    <td>ID Akun</td>
                    <td>: <input name="id_akun" size="10" value="<?php echo $row['id_akun']; ?>"></td>
                </tr>
                <tr>
                    <td>Tipe Akun</td>
                    <td>: <input name="tipe_akun" size="20" value="<?php echo $row['tipe_akun']; ?>" /></td>
                </tr>
                
                <tr>
                    <td>Username</td>
                    <td>: <input name="username" size="30" value="<?php echo $row['username']; ?>"></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td>: <input name="password" size="30" value="<?php echo $row['password']; ?>"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Update">
                <input type="reset" value="Reset">
                <a href="halamanutamadb.php">Batal</a>
        </form>
    </body>
</html>
