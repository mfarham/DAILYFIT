<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Input Barang</title>
</head>
<body>
    <H2>Insert Produk</H2>
    <table>
        <form action="" method="POST" class="form-item" enctype="multipart/form-data">
        <tr>
            <td>
                <label for="id">ID Barang</label>
            </td>
            <td>
                <input type="text" name="id_produk"  placeholder="Masukkan Id">
            </td>
        </tr> 
        <tr>
            <td>
                <label for="nama">Nama Barang</label>
            </td>
            <td>
                <input type="text" name="nama_produk" placeholder="Masukkan Nama">
            </td>
        </tr> 
        <tr>
            <td>
                <label for="harga">Harga Barang</label>
            </td>
            <td>
                <input type="text" name="harga_produk" placeholder="Masukkan Harga">
            </td>
        </tr> 
        <tr>
            <td>
                <label for="berat">Berat Produk</label>
            </td>
            <td>
                <input type="text" name="berat_produk" placeholder="Masukkan Berat">
            </td>
        </tr> 
        <tr>
            <td>
                <label for="foto_produk">Foto Barang</label>
            </td>
            <td>
                <input type="file" name="foto_produk"  placeholder="Masukkan Foto">
            </td>
        </tr> 
        <tr>
            <td>
                <label for="deskripsi_produk">Deskripsi Produk</label>
            </td>
            <td>
                <input type="text" name="deskripsi_produk" placeholder="Masukkan Deskripsi">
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

$id_produk         = $_POST["id_produk"];
$nama_produk       = $_POST["nama_produk"];
$harga_produk      = $_POST["harga_produk"];
$berat_produk      = $_POST["berat_produk"];
$foto_produk       = $_FILES["foto_produk"]['name'];
$deskripsi_produk  = $_POST["deskripsi_produk"];

$target_dir = "file_upload/";
$target_file = $target_dir . basename($_FILES["foto_produk"]["name"]);

if(move_uploaded_file($_FILES["foto_produk"]["tmp_name"], $target_file)){
    echo "The file ". htmlspecialchars(basename($_FILES["foto_produk"]["name"])). " Has been uploaded";
}

mysqli_query($koneksi, "INSERT INTO produk VALUES('$id_produk','$nama_produk','$harga_produk',
    '$berat_produk','$foto_produk','$deskripsi_produk')")
or die(mysqli_error($koneksi));

echo "<meta http-equiv='refresh' content='1;url=http://localhost/dailyfit/produk.php'>";
}
?>