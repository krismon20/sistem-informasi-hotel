<!--NIM   : 10122353-->
<!--NAMA  : Krisnover Aritonang-->
<!--KELAS : IF-10-->
<html>
    <head>
        <title>Tampil Tabel Customer</title>
    </head>
    <body>
        <center>
        <font size=7>
        Tampil Tabel Customer<br>
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No
            <td width=100><center>ID Customer
            <td width=200><center>Nama Customer
            <td width=150><center>Tanggal Lahir
            <td width=100><center>Jenis Kelamin
            <td width=250><center>Alamat
            <td width=150><center>Kebangsaan
            <td width=150><center>No Telepon
            <td width=200><center>Email
            <td width=100><center>ID Akun
            <td width=200><center>Proses</td>
        <?php
        require ("koneksidb.php");
        $sql = "SELECT * FROM customer";
        $hasil = mysqli_query($conn, $sql);
        $row = mysqli_fetch_row($hasil);
        
        $n = 1;
        do {
            list($id_customer, $nama_customer, $tanggal_lahir, $jenis_kelamin, $alamat, $kebangsaan, $no_telepon, $email, $id_akun) = $row;
            echo "<tr>
                    <td align=center>$n</td>
                    <td align=center>$id_customer</td>
                    <td align=center>$nama_customer</td>
                    <td align=center>$tanggal_lahir</td>
                    <td align=center>$jenis_kelamin</td>
                    <td align=center>$alamat</td>
                    <td align=center>$kebangsaan</td>
                    <td align=center>$no_telepon</td>
                    <td align=center>$email</td>
                    <td align=center>$id_akun</td>
                    <td align=center>
                        <a href='view_cos.php?id_customer=$id_customer'>View</a>
                        <a href='edit_costumer.php?id_customer=$id_customer'>Update</a> 
                        <a href='hapus_cos.php?id_customer=$id_customer' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\">Delete</a>
                    </td>
                 </tr>";
            $n++;
        } while ($row = mysqli_fetch_row($hasil));
        ?>
            <tr><td align="center" colspan="11"><a href="tambah_costumer.php">Tambah Data Customer</a></td>
    </body>
</html>
