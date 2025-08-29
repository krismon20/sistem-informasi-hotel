<!--NIM   : 10122353-->
<!--NAMA  : Krisnover Aritonang-->
<!--KELAS : IF-10-->
<html>
    <head>
        <title>Tampil Tabel Hotel</title>
    </head>
    <body>
        <center>
        <font size=7>
        Tampil Tabel Hotel<br>
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No
            <td width=100><center>ID Hotel
            <td width=200><center>Nama Hotel
            <td width=250><center>Alamat
            <td width=150><center>Fasilitas
            <td width=200><center>Email
            <td width=200><center>Proses</td>
        <?php
        require ("koneksidb.php");
        $sql = "SELECT * FROM hotel";
        $hasil = mysqli_query($conn, $sql);
        $row = mysqli_fetch_row($hasil);
        
        $n = 1;
        do {
            list($id_hotel, $nama_hotel, $alamat, $fasilitas, $email) = $row;
            echo "<tr>
                    <td align=center>$n</td>
                    <td align=center>$id_hotel</td>
                    <td align=center>$nama_hotel</td>
                    <td align=center>$alamat</td>
                    <td align=center>$fasilitas</td>
                    <td align=center>$email</td>
                    <td align=center>
                        <a href='view_hotel.php?id_hotel=$id_hotel'>View</a>
                        <a href='edit_hotel.php?id_hotel=$id_hotel'>Update</a> 
                        <a href='hapus_hotel.php?id_hotel=$id_hotel' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\">Delete</a>
                    </td>
                 </tr>";
            $n++;
        } while ($row = mysqli_fetch_row($hasil));
        ?>
            <tr><td align="center" colspan="7"><a href="tambah_hotel.php">Tambah Data Hotel</a></td>
    </body>
</html>
