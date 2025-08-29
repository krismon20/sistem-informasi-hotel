<html>
    <head>
        <title>View Data Kamar</title>
    </head>
    <body align="center">
        <h1>View Data Kamar</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_kamar = $_GET['id_kamar'];
            $sql = "SELECT * FROM kamar WHERE id_kamar = '$id_kamar'";
            $query = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($query);
        ?>

        <form name="fkamar" action="update_kamar.php" method="post">
            <input type="hidden" name="id_kamar" value="<?php echo $id_kamar; ?>" />
            <table align="center">
                <tr>
                    <td>ID Kamar</td>
                    <td>: <?php echo htmlspecialchars($row['id_kamar']); ?></td>
                </tr>
                <tr>
                    <td>Tipe Kamar</td>
                    <td>: <?php echo htmlspecialchars($row['tipe_kamar']); ?></td>
                </tr>
                <tr>
                    <td>Nomor Kamar</td>
                    <td>: <?php echo htmlspecialchars($row['nomor_kamar']); ?></td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td>: <?php echo htmlspecialchars($row['harga']); ?></td>
                </tr>
                <tr>
                    <td>Status Kamar</td>
                    <td>: <?php echo htmlspecialchars($row['status_kamar']); ?></td>
                </tr>
                <tr>
                    <td>Informasi Kamar</td>
                    <td>: <?php echo htmlspecialchars($row['informasi_kamar']); ?></td>
                </tr>
                <tr>
                    <td>ID Hotel</td>
                    <td>: <?php echo htmlspecialchars($row['id_hotel']); ?></td>
                </tr>
            </table>
            <hr>
                <?php
                    echo "<a href='edit_kamar.php?id_kamar=$id_kamar'>Edit</a> "; 
                    echo "<a href='tambah_kamar.php'>Tambah Baru</a> ";
                    echo "<a href='halaman_kamar.php'>Kembali</a>";
                ?>
        </form>
    </body>
</html>
