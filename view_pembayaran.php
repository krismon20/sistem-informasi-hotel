<html>
    <head>
        <title>View Data Pembayaran</title>
    </head>
    <body align="center">
        <h1>View Data Pembayaran</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_pembayaran = $_GET['id_pembayaran'];
            $sql = "SELECT * FROM pembayaran WHERE id_pembayaran = '$id_pembayaran'";
            $query = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($query);
        ?>

        <form name="fpembayaran" action="update_pembayaran.php" method="post">
            <input type="hidden" name="id_pembayaran" value="<?php echo $id_pembayaran; ?>" />
            <table align="center">
                <tr>
                    <td>ID Pembayaran</td>
                    <td>: <?php echo htmlspecialchars($row['id_pembayaran']); ?></td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td>: <?php echo htmlspecialchars($row['metode_pembayaran']); ?></td>
                </tr>
                <tr>
                    <td>Tanggal Pembayaran</td>
                    <td>: <?php echo htmlspecialchars($row['tanggal_pembayaran']); ?></td>
                </tr>
                <tr>
                    <td>Jumlah Pembayaran</td>
                    <td>: <?php echo htmlspecialchars($row['jmlh_pembayaran']); ?></td>
                </tr>
                <tr>
                    <td>Status Pembayaran</td>
                    <td>: <?php echo htmlspecialchars($row['status_pembayaran']); ?></td>
                </tr>
                <tr>
                    <td>ID Pemesanan</td>
                    <td>: <?php echo htmlspecialchars($row['id_pemesanan']); ?></td>
                </tr>
            </table>
            <hr>
                <?php
                    echo "<a href='edit_pembayaran.php?id_pembayaran=$id_pembayaran'>Edit</a> "; 
                    echo "<a href='tambah_pembayaran.php'>Tambah Baru</a> ";
                    echo "<a href='halaman_pembayaran.php'>Kembali</a>";
                ?>
        </form>
    </body>
</html>
