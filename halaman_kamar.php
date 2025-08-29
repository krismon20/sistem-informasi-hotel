<!-- NIM   : 10122353 -->
<!-- NAMA  : Krisnover Aritonang -->
<!-- KELAS : IF-10 -->
<html>
    <head>
        <title>Tampil Tabel Kamar</title>
    </head>
    <body>
        <center>
        <font size=7>
        Tampil Tabel Kamar<br>
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No</center></td>
            <td width=100><center>ID Kamar</center></td>
            <td width=150><center>Tipe Kamar</center></td>
            <td width=100><center>Nomor Kamar</center></td>
            <td width=100><center>Harga</center></td>
            <td width=150><center>Status Kamar</center></td>
            <td width=200><center>Informasi Kamar</center></td>
            <td width=100><center>ID Hotel</center></td>
            <td width=200><center>Proses</center></td>
        </tr>
        <?php
        require ("koneksidb.php");
        $sql = "SELECT * FROM kamar";
        $hasil = mysqli_query($conn, $sql);
        $row = mysqli_fetch_row($hasil);
        
        $n = 1;
        do {
            list($id_kamar, $tipe_kamar, $nomor_kamar, $harga, $status_kamar, $informasi_kamar, $id_hotel) = $row;
            echo "<tr>
                    <td align=center>$n</td>
                    <td align=center>$id_kamar</td>
                    <td align=center>$tipe_kamar</td>
                    <td align=center>$nomor_kamar</td>
                    <td align=center>$harga</td>
                    <td align=center>$status_kamar</td>
                    <td align=center>$informasi_kamar</td>
                    <td align=center>$id_hotel</td>
                    <td align=center>
                        <a href='view_kamar.php?id_kamar=$id_kamar'>View</a>
                        <a href='edit_kamar.php?id_kamar=$id_kamar'>Update</a> 
                        <a href='hapus_kamar.php?id_kamar=$id_kamar' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\">Delete</a>
                    </td>
                 </tr>";
            $n++;
        } while ($row = mysqli_fetch_row($hasil));
        ?>
        <tr><td align="center" colspan="9"><a href="tambah_kamar.php">Tambah Data Kamar</a></td></tr>
    </body>
</html>
