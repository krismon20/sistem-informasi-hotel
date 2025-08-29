<!-- NIM   : 10122353 -->
<!-- NAMA  : Krisnover Aritonang -->
<!-- KELAS : IF-10 -->
<html>
    <head>
        <title>Tampil Tabel Pembayaran</title>
    </head>
    <body>
        <center>
        <font size=7>
        Tampil Tabel Pembayaran<br>
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No
            <td width=100><center>ID Pembayaran
            <td width=200><center>Metode Pembayaran
            <td width=150><center>Tanggal Pembayaran
            <td width=100><center>Jumlah Pembayaran
            <td width=150><center>Status Pembayaran
            <td width=100><center>ID Pemesanan
            <td width=200><center>Proses</td>
        <?php
        require ("koneksidb.php");
        $sql = "SELECT * FROM pembayaran";
        $hasil = mysqli_query($conn, $sql);
        $row = mysqli_fetch_row($hasil);
        
        $n = 1;
        do {
            list($id_pembayaran, $metode_pembayaran, $tanggal_pembayaran, $jmlh_pembayaran, $status_pembayaran, $id_pemesanan) = $row;
            echo "<tr>
                    <td align=center>$n</td>
                    <td align=center>$id_pembayaran</td>
                    <td align=center>$metode_pembayaran</td>
                    <td align=center>$tanggal_pembayaran</td>
                    <td align=center>$jmlh_pembayaran</td>
                    <td align=center>$status_pembayaran</td>
                    <td align=center>$id_pemesanan</td>
                    <td align=center>
                        <a href='view_pembayaran.php?id_pembayaran=$id_pembayaran'>View</a>
                        <a href='edit_pembayaran.php?id_pembayaran=$id_pembayaran'>Update</a> 
                        <a href='hapus_pembayaran.php?id_pembayaran=$id_pembayaran' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\">Delete</a>
                    </td>
                 </tr>";
            $n++;
        } while ($row = mysqli_fetch_row($hasil));
        ?>
            <tr><td align="center" colspan="8"><a href="tambah_pembayaran.php">Tambah Data Pembayaran</a></td>
    </body>
</html>
