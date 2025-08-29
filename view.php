<html>
    <head>
        <title>View Data Akun</title>
    </head>
    <body align="center">
        <h1>View Data Akun</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_akun = $_GET['id_akun'];
            $sql = "SELECT * FROM akun WHERE id_akun = '$id_akun'";
            $query = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($query);
        ?>

        <form name="fakun" action="update.php" method="post">
            <input type="hidden" name="id_akun" value="<?php echo $id_akun; ?>" />
            <table align="center">
                <tr>
                    <td>ID Akun</td>
                    <td>: <?php echo $row['id_akun']; ?></td>
                </tr>
                <tr>
                    <td>Tipe Akun</td>
                    <td>: <?php echo $row['tipe_akun']; ?></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td>: <?php echo $row['username']; ?>
                    </td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td>: <?php echo $row['password']; ?>
                    </td>
                </tr>
            </table>
            <hr>
                <?php
                    echo "<a href='edit.php?id_akun=$id_akun'>Edit</a> "; 
                    echo "<a href='tambah.php'>Tambah Baru</a> ";
                    echo "<a href='halamanutamadb.php'>Kembali</a>";
                ?>
        </form>
    </body>
</html>
