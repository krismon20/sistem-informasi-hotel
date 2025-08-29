<!-- NIM   : 10122353 -->
<!-- NAMA  : Krisnover Aritonang -->
<!-- KELAS : IF-10 -->
<html>
    <head>
        <title>Tampil Tabel Pegawai</title>
    </head>
    <body>
        <center>
        <font size=7>
        Tampil Tabel Pegawai<br>
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No
            <td width=100><center>ID Pegawai
            <td width=200><center>Nama Pegawai
            <td width=150><center>Tanggal Lahir
            <td width=100><center>Jenis Kelamin
            <td width=250><center>Alamat
            <td width=100><center>Posisi
            <td width=150><center>No Telepon
            <td width=100><center>ID Akun
            <td width=100><center>ID Hotel
            <td width=200><center>Proses</td>
        <?php
        require ("koneksidb.php");
        $sql = "SELECT * FROM pegawai";
        $hasil = mysqli_query($conn, $sql);
        $row = mysqli_fetch_row($hasil);
        
        $n = 1;
        do {
            list($id_pegawai, $nama_pegawai, $tanggal_lahir, $jenis_kelamin, $alamat, $posisi, $no_telepon, $id_akun, $id_hotel) = $row;
            echo "<tr>
                    <td align=center>$n</td>
                    <td align=center>$id_pegawai</td>
                    <td align=center>$nama_pegawai</td>
                    <td align=center>$tanggal_lahir</td>
                    <td align=center>$jenis_kelamin</td>
                    <td align=center>$alamat</td>
                    <td align=center>$posisi</td>
                    <td align=center>$no_telepon</td>
                    <td align=center>$id_akun</td>
                    <td align=center>$id_hotel</td>
                    <td align=center>
                        <a href='view_pegawai.php?id_pegawai=$id_pegawai'>View</a>
                        <a href='edit_pegawai.php?id_pegawai=$id_pegawai'>Update</a> 
                        <a href='hapus_pegawai.php?id_pegawai=$id_pegawai' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\">Delete</a>
                    </td>
                 </tr>";
            $n++;
        } while ($row = mysqli_fetch_row($hasil));
        ?>
            <tr><td align="center" colspan="11"><a href="tambah_pegawai.php">Tambah Data Pegawai</a></td>
    </body>
</html>
