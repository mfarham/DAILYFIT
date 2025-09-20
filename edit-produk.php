<?php
    include "koneksi.php";
    $id = $_GET['id_produk'];
    $ambilData = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
    $data=mysqli_fetch_array($ambilData);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>
<body>
    <table>
         Edit Data produk
            </div>
            <div class="card-body">
                <form action="" method="POST" class="form-item">
                 <tr       class="form-group">
                      <td> 
                        <label for="id_produk">ID Produk</label>
                      </td>
                      <td> 
                        <input type="text" name="id_produk" value="<?php echo $data['id_produk'] ?>" class="form-control col-md-9" placeholder="Masukkan ID">
                      </td>
                </tr>

                    <tr class="form-group">
                        <td> <label for="nama_produk">Nama Produk</label></td>
                        <td><input type="text" name="nama_produk" value="<?php echo $data['nama_produk'] ?>" class="form-control col-md-9" placeholder="Masukkan Telepon"></td>
                    </tr>

                    <tr class="form-group">
                       <td> <label for="harga_produk">harga_produk</label></td>
                       <td> <input type="text" name="harga_produk" value="<?php echo $data['harga_produk'] ?>" class="form-control col-md-9" placeholder="Masukkan Alamat"></td>
                    </tr>

                    <tr class="form-group">
                        <td><label for="berat_produk">Berat Produk</label></td>
                        <td><input type="text" name="berat_produk" value="<?php echo $data['berat_produk'] ?>" class="form-control col-md-9" placeholder="Masukkan Kota"></td>
                    </tr>

                    <tr class="form-group">
                        <td> <label for="foto_produk">Foto produk</label></td>
                        <td> <input type="file" name="foto_produk" value="<?php echo $data['foto_produk'] ?>" class="form-control col-md-9" placeholder="Masukkan Kodepos"></td>
                    </tr>
                    <tr class="form-group">
                        <td><label for="deskripsi_produk">Deskripsi Produk</label></td>
                        <td><input type="text" name="deskripsi_produk" value="<?php echo $data['deskripsi_produk'] ?>" class="form-control col-md-9" placeholder="Masukkan Kota"></td>
                    </tr>

                    <td><button type="submit" class="btn btn-primary" name="simpan">SIMPAN</button></td>
                    <td><button type="reset" class="btn btn-danger">BATAL</button></td>
                </form>

            </div>
        </div>
    </div>

</table>
</body>
</html>

<?php
        if(isset($_POST['simpan']))
        {
            $id_produk         = $_POST["id_produk"];
            $nama_produk       = $_POST["nama_produk"];
            $harga_produk      = $_POST["harga_produk"];
            $berat_produk      = $_POST["berat_produk"];
            $foto_produk       = $_POST["foto_produk"];
            $deskripsi_produk  = $_POST["deskripsi_produk"];

            mysqli_query($koneksi, "UPDATE produk 
            SET id_produk='$id_produk', nama_produk='$nama_produk', harga_produk='$harga_produk', berat_produk='$berat_produk', foto_produk='$foto_produk',
            deskripsi_produk='$deskripsi_produk'
            WHERE id_produk='$id'") or die(mysqli_error($koneksi));

            echo "<div align='center'><h5> Silahkan Tunggu, Data Sedang DiUpdate.... </h5></div>";
            echo "<meta http-equiv='refresh' content='1;url=http://localhost/dailyfit/produk.php'>";
        }