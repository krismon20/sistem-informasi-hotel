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
            <td width=200><center>Nama Layanan
            <td width=100><center>Harga
            <td width=300><center>Deskripsi
            <td width=100><center>ID Hotel
            <td width=200><center>Proses</td>
        <?php
        require ("koneksidb.php");
        $sql = "SELECT * FROM layanan";
        $hasil = mysqli_query($conn, $sql);
        $row = mysqli_fetch_row($hasil);
        
        $n = 1;
        do {
            list($id_layanan, $nama_layanan, $harga, $deskripsi, $id_hotel) = $row;
            echo "<tr>
                    <td align=center>$n</td>
                    <td align=center>$id_layanan</td>
                    <td align=center>$nama_layanan</td>
                    <td align=center>$harga</td>
                    <td align=center>$deskripsi</td>
                    <td align=center>$id_hotel</td>
                    <td align=center>
                        <a href='view_layanan.php?id_layanan=$id_layanan'>View</a>
                        <a href='edit_layanan.php?id_layanan=$id_layanan'>Update</a> 
                        <a href='hapus_layanan.php?id_layanan=$id_layanan' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\">Delete</a>
                    </td>
                 </tr>";
            $n++;
        } while ($row = mysqli_fetch_row($hasil));
        ?>
            <tr><td align="center" colspan="7"><a href="tambah_layanan.php">Tambah Data Layanan</a></td>
    </body>
</html>
