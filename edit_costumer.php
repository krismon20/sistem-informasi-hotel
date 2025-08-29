<html>
    <head>
        <title>Update Data Customer</title>
    </head>
    <body align="center">
        <h1>Update Data Customer</h1>
        <hr>
        <?php
            include 'koneksidb.php';
            $id_customer = $_GET['id_customer'];
            $sql = "SELECT * FROM customer WHERE id_customer = '$id_customer'";
            $query  = mysqli_query($conn, $sql);
            $row   = mysqli_fetch_array($query);

            // membuat function untuk set aktif radio button
            function active_radio_button($value,$input){
                // apabila value dari radio sama dengan yang di input
                $result =  $value==$input?'checked':'';
                return $result;
            }
        ?>

        <form name="fcustomer" action="update_costumer.php" method="post">
            <input type="hidden" name="id_customer" value="<?php echo $id_customer; ?>" />
            <table align="center">
                <tr>
                    <td>ID Customer</td>
                    <td>: <input name="id_customer" size="10" value="<?php echo $row['id_customer']; ?>"></td>
                </tr>
                <tr>
                    <td>Nama Customer</td>
                    <td>: <input name="nama_customer" size="50" value="<?php echo $row['nama_customer']; ?>" /></td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>: <input type="date" name="tanggal_lahir" value="<?php echo $row['tanggal_lahir']; ?>"></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>: 
                        <input type="radio" name="jenis_kelamin" value="L" <?php echo active_radio_button("L", $row['jenis_kelamin']); ?>>Laki-laki
                        <input type="radio" name="jenis_kelamin" value="P" <?php echo active_radio_button("P", $row['jenis_kelamin']); ?>>Perempuan
                    </td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <input name="alamat" size="100" value="<?php echo $row['alamat']; ?>"></td>
                </tr>
                <tr>
                    <td>Kebangsaan</td>
                    <td>: <input name="kebangsaan" size="30" value="<?php echo $row['kebangsaan']; ?>"></td>
                </tr>
                <tr>
                    <td>No Telepon</td>
                    <td>: <input name="no_telepon" size="15" value="<?php echo $row['no_telepon']; ?>"></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: <input name="email" size="50" value="<?php echo $row['email']; ?>"></td>
                </tr>
                <tr>
                    <td>ID Akun</td>
                    <td>: <input name="id_akun" size="10" value="<?php echo $row['id_akun']; ?>"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Update">
                <input type="reset" value="Reset">
                <a href="halamanutama_cos.php">Batal</a>
        </form>
    </body>
</html>
