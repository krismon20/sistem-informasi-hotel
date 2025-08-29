<!-- NIM   : 10122353 -->
<!-- NAMA  : Krisnover Aritonang -->
<!-- KELAS : IF-10 -->
<html>
    <head>
        <title>Tampil Tabel Layanan</title>
    </head>
    <body>
        <center>
        <font size=7>
        Tampil Tabel Layanan<br>
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No
            <td width=100><center>ID Layanan
            <td width=150><center>Tanggal Layanan
            <td width=150><center>Jumlah
            <td width=100><center>ID Pemesanan
            <td width=200><center>Proses</td>
        <?php
        require ("koneksidb.php");
        $sql = "SELECT * FROM pemesanan_layanan";
        $hasil = mysqli_query($conn, $sql);
        $row = mysqli_fetch_row($hasil);
        
        $n = 1;
        do {
            list($jumlah, $tanggal_layanan, $id_layanan, $id_pemesanan) = $row;
            echo "<tr>
                    <td align=center>$n</td>
                    <td align=center>$id_layanan</td>
                    <td align=center>$tanggal_layanan</td>
                    <td align=center>$jumlah</td>
                    <td align=center>$id_pemesanan</td>
                    <td align=center>
                        <a href='view_pesanlayan.php?id_layanan=$id_layanan'>View</a>
                        <a href='edit_pesanlayan.php?id_layanan=$id_layanan'>Update</a> 
                        <a href='hapus_pesanlayan.php?id_layanan=$id_layanan' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\">Delete</a>
                    </td>
                 </tr>";
            $n++;
        } while ($row = mysqli_fetch_row($hasil));
        ?>
            <tr><td align="center" colspan="6"><a href="tambah_pesanlayan.php">Tambah Data pemesanan Layanan</a></td>
    </body>
</html>
