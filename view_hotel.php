<html>
    <head>
        <title>View Data Hotel</title>
    </head>
    <body align="center">
        <h1>View Data Hotel</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_hotel = $_GET['id_hotel'];
            $sql = "SELECT * FROM hotel WHERE id_hotel = '$id_hotel'";
            $query = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($query);
        ?>

        <form name="fhotel" action="update_hotel.php" method="post">
            <input type="hidden" name="id_hotel" value="<?php echo $id_hotel; ?>" />
            <table align="center">
                <tr>
                    <td>ID Hotel</td>
                    <td>: <?php echo $row['id_hotel']; ?></td>
                </tr>
                <tr>
                    <td>Nama Hotel</td>
                    <td>: <?php echo $row['nama_hotel']; ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <?php echo $row['alamat']; ?>
                    </td>
                </tr>
                <tr>
                    <td>Fasilitas</td>
                    <td>: <?php echo $row['fasilitas']; ?>
                    </td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: <?php echo $row['email']; ?>
                    </td>
                </tr>
            </table>
            <hr>
                <?php
                    echo "<a href='edit_hotel.php?id_hotel=$id_hotel'>Edit</a> "; 
                    echo "<a href='tambah_hotel.php'>Tambah Baru</a> ";
                    echo "<a href='halamanhotel.php'>Kembali</a>";
                ?>
        </form>
    </body>
</html>
