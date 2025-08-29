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
            $sql = "SELECT * FROM pemesanan_layanan WHERE id_layanan = '$id_layanan'";
            $query = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($query);
        ?>

        <form name="fpesanlayan" action="update_layanan.php" method="post">
            <input type="hidden" name="id_layanan" value="<?php echo $id_layanan; ?>" />
            <table align="center">
                <tr>
                    <td>ID Layanan</td>
                    <td>: <?php echo htmlspecialchars($row['id_layanan']); ?></td>
                </tr>
                <tr>
                    <td>Tanggal Layanan</td>
                    <td>: <?php echo htmlspecialchars($row['tanggal_layanan']); ?></td>
                </tr>
                <tr>
                    <td>Jumlah</td>
                    <td>: <?php echo htmlspecialchars($row['jumlah']); ?></td>
                </tr>
                <tr>
                    <td>ID Pemesanan</td>
                    <td>: <?php echo htmlspecialchars($row['id_pemesanan']); ?></td>
                </tr>
            </table>
            <hr>
                <?php
                    echo "<a href='edit_pesanlayan.php?id_layanan=$id_layanan'>Edit</a> "; 
                    echo "<a href='tambah_pesanlayan.php'>Tambah Baru</a> ";
                    echo "<a href='halaman_pesanlayan.php'>Kembali</a>";
                ?>
        </form>
    </body>
</html>
