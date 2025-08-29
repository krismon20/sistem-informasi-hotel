<html>
    <head>
        <title>View Data Pegawai</title>
    </head>
    <body align="center">
        <h1>View Data Pegawai</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_pegawai = $_GET['id_pegawai'];
            $sql = "SELECT * FROM pegawai WHERE id_pegawai = '$id_pegawai'";
            $query = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($query);
        ?>

        <form name="fpegawai" action="update_pegawai.php" method="post">
            <input type="hidden" name="id_pegawai" value="<?php echo $id_pegawai; ?>" />
            <table align="center">
                <tr>
                    <td>ID Pegawai</td>
                    <td>: <?php echo htmlspecialchars($row['id_pegawai']); ?></td>
                </tr>
                <tr>
                    <td>Nama Pegawai</td>
                    <td>: <?php echo htmlspecialchars($row['nama_pegawai']); ?></td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>: <?php echo htmlspecialchars($row['tanggal_lahir']); ?></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>: <?php echo htmlspecialchars($row['jenis_kelamin']); ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <?php echo htmlspecialchars($row['alamat']); ?></td>
                </tr>
                <tr>
                    <td>Posisi</td>
                    <td>: <?php echo htmlspecialchars($row['posisi']); ?></td>
                </tr>
                <tr>
                    <td>No Telepon</td>
                    <td>: <?php echo htmlspecialchars($row['no_telepon']); ?></td>
                </tr>
                <tr>
                    <td>ID Akun</td>
                    <td>: <?php echo htmlspecialchars($row['id_akun']); ?></td>
                </tr>
                <tr>
                    <td>ID Hotel</td>
                    <td>: <?php echo htmlspecialchars($row['id_hotel']); ?></td>
                </tr>
            </table>
            <hr>
                <?php
                    echo "<a href='edit_pegawai.php?id_pegawai=$id_pegawai'>Edit</a> "; 
                    echo "<a href='tambah_pegawai.php'>Tambah Baru</a> ";
                    echo "<a href='halaman_pegawai.php'>Kembali</a>";
                ?>
        </form>
    </body>
</html>
