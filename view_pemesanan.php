<html>
    <head>
        <title>View Data Pemesanan</title>
    </head>
    <body align="center">
        <h1>View Data Pemesanan</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_pemesanan = $_GET['id_pemesanan'];
            $sql = "SELECT * FROM pemesanan WHERE id_pemesanan = '$id_pemesanan'";
            $query = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($query);
        ?>

        <form name="fpemesanan" action="update_pemesanan.php" method="post">
            <input type="hidden" name="id_pemesanan" value="<?php echo $id_pemesanan; ?>" />
            <table align="center">
                <tr>
                    <td>ID Pemesanan</td>
                    <td>: <?php echo htmlspecialchars($row['id_pemesanan']); ?></td>
                </tr>
                <tr>
                    <td>Tanggal Check-in</td>
                    <td>: <?php echo htmlspecialchars($row['tanggal_checkin']); ?></td>
                </tr>
                <tr>
                    <td>Tanggal Check-out</td>
                    <td>: <?php echo htmlspecialchars($row['tanggal_checkout']); ?></td>
                </tr>
                <tr>
                    <td>Tipe Tamu</td>
                    <td>: <?php echo htmlspecialchars($row['tipe_tamu']); ?></td>
                </tr>
                <tr>
                    <td>Jumlah Kamar</td>
                    <td>: <?php echo htmlspecialchars($row['jmlh_kamar']); ?></td>
                </tr>
                <tr>
                    <td>Jumlah Tamu</td>
                    <td>: <?php echo htmlspecialchars($row['jmlh_tamu']); ?></td>
                </tr>
                <tr>
                    <td>ID Pegawai</td>
                    <td>: <?php echo htmlspecialchars($row['id_pegawai']); ?></td>
                </tr>
                <tr>
                    <td>ID Customer</td>
                    <td>: <?php echo htmlspecialchars($row['id_customer']); ?></td>
                </tr>
                <tr>
                    <td>ID Kamar</td>
                    <td>: <?php echo htmlspecialchars($row['id_kamar']); ?></td>
                </tr>
            </table>
            <hr>
                <?php
                    echo "<a href='edit_pemesanan.php?id_pemesanan=$id_pemesanan'>Edit</a> "; 
                    echo "<a href='tambah_pemesanan.php'>Tambah Baru</a> ";
                    echo "<a href='halaman_pemesanan.php'>Kembali</a>";
                ?>
        </form>
    </body>
</html>
