<html>
    <head>
        <title>View Data Customer</title>
    </head>
    <body align="center">
        <h1>View Data Customer</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_customer = $_GET['id_customer'];
            $sql = "SELECT * FROM customer WHERE id_customer = '$id_customer'";
            $query = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($query);
        ?>

        <form name="fcustomer" action="update.php" method="post">
            <input type="hidden" name="id_customer" value="<?php echo $id_customer; ?>" />
            <table align="center">
                <tr>
                    <td>ID Customer</td>
                    <td>: <?php echo $row['id_customer']; ?></td>
                </tr>
                <tr>
                    <td>Nama Customer</td>
                    <td>: <?php echo $row['nama_customer']; ?></td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>: <?php echo $row['tanggal_lahir']; ?></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>: <?php echo $row['jenis_kelamin']; ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <?php echo $row['alamat']; ?></td>
                </tr>
                <tr>
                    <td>Kebangsaan</td>
                    <td>: <?php echo $row['kebangsaan']; ?></td>
                </tr>
                <tr>
                    <td>No Telepon</td>
                    <td>: <?php echo $row['no_telepon']; ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: <?php echo $row['email']; ?></td>
                </tr>
                <tr>
                    <td>ID Akun</td>
                    <td>: <?php echo $row['id_akun']; ?></td>
                </tr>
            </table>
            <hr>
                <?php
                    echo "<a href='edit_costumer.php?id_customer=$id_customer'>Edit</a> "; 
                    echo "<a href='tambah_costumer.php'>Tambah Baru</a> ";
                    echo "<a href='halamanutama_cos.php'>Kembali</a>";
                ?>
        </form>
    </body>
</html>
