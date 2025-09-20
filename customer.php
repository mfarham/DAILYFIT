<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sample Data Customer</title>
</head>
<body>
    <h1>Input Customer</h1>
    <table>
        <form action="" method="POST" class="form-item" enctype="multipart/form-data">
        <tr>
            <td>
                <label for="nama">Nama</label>
            </td>
            <td>
                <input type="text" name="nama"  placeholder="Masukkan Nama">
            </td>
        </tr> 
        <tr>
            <td>
                <label for="telp">No telp</label>
            </td>
            <td>
                <input type="text" name="telp" placeholder="Masukkan Nomor Telp">
            </td>
        </tr>
        <tr>
            <td>
                <label for="alamat">alamat</label>
            </td>
            <td>
                <input type="text" name="alamat" placeholder="Masukkan Alamat">
            </td>
        </tr>  
        <tr>
            <td>
                <label for="kota">Kota</label>
            </td>
            <td>
                <input type="text" name="kota" placeholder="Masukkan kota">
            </td>
        </tr> 
        <tr>
            <td>
                <label for="kodepos">Kode Pos</label>
            </td>
            <td>
                <input type="text" name="kodepos" placeholder="Masukkan Kode Pos">
            </td>
        </tr> 
        <tr>
            <td>
                <button type="submit" class="btn btn-primary" name="simpan">SIMPAN</button>
                <button type="reset" class="btn btn-danger">BATAL</button>
            </td>
        </tr>
    </form>
    </table>

</body>
</html>

<?php

        include "koneksi.php";
        if(isset($_POST['simpan']))
        {
            $nama       = $_POST['nama'];
            $telp       = $_POST['telp'];
            $alamat     = $_POST['alamat'];
            $kota       = $_POST['kota'];
            $kodepos    = $_POST['kodepos'];

            mysqli_query($koneksi, "INSERT INTO customer VALUES('',
                '$nama','$telp', '$alamat', '$kota', '$kodepos'
            )") or die(mysqli_error($koneksi));

            echo "<div align='center'><h5> Silahkan Tunggu, Data Sedang Disimpan.... </h5></div>";
            echo "<meta http-equiv='refresh' content='1;url=http://localhost/dailyfit/data-customer.php'>";
        }
?>