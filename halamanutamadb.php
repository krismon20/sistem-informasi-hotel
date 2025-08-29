<!--NIM   : 10122353-->
<!--NAMA  : Krisnover Aritonang-->
<!--KELAS : IF-10-->
<html>
    <head>
        <title>Tampil Tabel Akun</title>
    </head>
    <body>
        <center>
        <font size=7>
        Tampil Tabel Akun<br>
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No
            <td width=100><center>ID Akun
            <td width=200><center>Tipe Akun
            <td width=200><center>Username
            <td width=200><center>Password
            <td width=200><center>Proses</td>
        <?php
        require ("koneksidb.php");
        $sql = "SELECT * FROM akun";
        $hasil = mysqli_query($conn, $sql);
        $row = mysqli_fetch_row($hasil);
        
        $n = 1;
        do {
            list($id_akun, $tipe_akun, $username, $password) = $row;
            echo "<tr>
                    <td align=center>$n</td>
                    <td align=center>$id_akun</td>
                    <td align=center>$tipe_akun</td>
                    <td align=center>$username</td>
                    <td align=center>$password</td>
                    <td align=center>
                        <a href='view.php?id_akun=$id_akun'>View</a>
                        <a href='edit.php?id_akun=$id_akun'>Update</a> 
                        <a href='hapus.php?id_akun=$id_akun' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\">Delete</a>
                    </td>
                 </tr>";
            $n++;
        } while ($row = mysqli_fetch_row($hasil));
        ?>
            <tr><td align="center" colspan="6"><a href="tambah.php">Tambah Data Akun</a></td>
    </body>
</html>
