<!-- NIM   : 10122353 -->
<!-- NAMA  : Krisnover Aritonang -->
<!-- KELAS : IF-10 -->
<html>
    <head>
        <title>Tampil Tabel Pemesanan</title>
    </head>
    <body>
        <center>
        <font size=7>
        Tampil Tabel Pemesanan<br>
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No
            <td width=100><center>ID Pemesanan
            <td width=150><center>Tanggal Check-in
            <td width=150><center>Tanggal Check-out
            <td width=150><center>Tipe Tamu
            <td width=100><center>Jumlah Kamar
            <td width=100><center>Jumlah Tamu
            <td width=100><center>ID Pegawai
            <td width=100><center>ID Customer
            <td width=100><center>ID Kamar
            <td width=200><center>Proses</td>
        <?php
        require ("koneksidb.php");
        $sql = "SELECT * FROM pemesanan";
        $hasil = mysqli_query($conn, $sql);
        $row = mysqli_fetch_row($hasil);
        
        $n = 1;
        do {
            list($id_pemesanan, $tanggal_checkin, $tanggal_checkout, $tipe_tamu, $jmlh_kamar, $jmlh_tamu, $id_pegawai, $id_customer, $id_kamar) = $row;
            echo "<tr>
                    <td align=center>$n</td>
                    <td align=center>$id_pemesanan</td>
                    <td align=center>$tanggal_checkin</td>
                    <td align=center>$tanggal_checkout</td>
                    <td align=center>$tipe_tamu</td>
                    <td align=center>$jmlh_kamar</td>
                    <td align=center>$jmlh_tamu</td>
                    <td align=center>$id_pegawai</td>
                    <td align=center>$id_customer</td>
                    <td align=center>$id_kamar</td>
                    <td align=center>
                        <a href='view_pemesanan.php?id_pemesanan=$id_pemesanan'>View</a>
                        <a href='edit_pemesanan.php?id_pemesanan=$id_pemesanan'>Update</a> 
                        <a href='hapus_pemesanan.php?id_pemesanan=$id_pemesanan' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\">Delete</a>
                    </td>
                 </tr>";
            $n++;
        } while ($row = mysqli_fetch_row($hasil));
        ?>
            <tr><td align="center" colspan="11"><a href="tambah_pemesanan.php">Tambah Data Pemesanan</a></td>
    </body>
</html>
