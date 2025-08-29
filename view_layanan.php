<html>
    <head>
        <title>View Data Layanan</title>
    </head>
    <body align="center">
        <h1>View Data Layanan</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_layanan = $_GET['id_layanan'];
            $sql = "SELECT * FROM layanan WHERE id_layanan = '$id_layanan'";
            $query = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($query);
        ?>

        <form name="flayanan" action="update_layanan.php" method="post">
            <input type="hidden" name="id_layanan" value="<?php echo $id_layanan; ?>" />
            <table align="center">
                <tr>
                    <td>ID Layanan</td>
                    <td>: <?php echo htmlspecialchars($row['id_layanan']); ?></td>
                </tr>
                <tr>
                    <td>Nama Layanan</td>
                    <td>: <?php echo htmlspecialchars($row['nama_layanan']); ?></td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td>: <?php echo htmlspecialchars($row['harga']); ?></td>
                </tr>
                <tr>
                    <td>Deskripsi</td>
                    <td>: <?php echo htmlspecialchars($row['deskripsi']); ?></td>
                </tr>
                <tr>
                    <td>ID Hotel</td>
                    <td>: <?php echo htmlspecialchars($row['id_hotel']); ?></td>
                </tr>
            </table>
            <hr>
                <?php
                    echo "<a href='edit_layanan.php?id_layanan=$id_layanan'>Edit</a> "; 
                    echo "<a href='tambah_layanan.php'>Tambah Baru</a> ";
                    echo "<a href='halaman_layanan.php'>Kembali</a>";
                ?>
        </form>
    </body>
</html>
