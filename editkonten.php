<?php
    include "koneksi.php";
    $id = $_GET['kdkonten'];
    $ambilData = mysqli_query($koneksi, "SELECT * FROM konten WHERE kdkonten='$id'");
    $data=mysqli_fetch_array($ambilData);
?>

<form action="" method="POST" class="form-item">
    <table>
            <tr class="form-group">
                <td> 
                    <label for="desckonten">Deskripsi Produk</label>
                </td>
                <td> 
                    <input type="text" name="desckonten" value="<?php echo $data['desckonten'] ?>" class="form-control col-md-9" placeholder="Masukkan Deskripsi">
                </td>
            </tr>

            <tr class="form-group">
                <td> <label for="vidio1">Link VIdio 1</label></td>
                <td><input type="text" name="vidio1" value=<?php echo $data['vidio1'] ?> class="form-control col-md-9" placeholder="Masukkan Link Vidio 1"></td>
            </tr>

            <tr class="form-group">
                <td> <label for="vidio2">Link VIdio 2 </label></td>
                <td><input type="text" name="vidio2" value=<?php echo $data['vidio2'] ?> class="form-control col-md-9" placeholder="Masukkan Link Vidio 2"></td>
            </tr>
            <td><button type="submit" class="btn btn-primary" name="simpan">SIMPAN</button></td>
            <td><button type="reset" class="btn btn-danger">BATAL</button></td>
    </table>
</form>

<?php
        if(isset($_POST['simpan']))
        {
            $desckonten      = $_POST["desckonten"];
            $vidio1       = $_POST["vidio1"];
            $vidio2  = $_POST["vidio2"];

            mysqli_query($koneksi, "UPDATE konten 
            SET desckonten='$desckonten', vidio1='$vidio1', vidio2='$vidio2'
            WHERE kdkonten='$id'") or die(mysqli_error($koneksi));

            echo "<div align='center'><h5> Silahkan Tunggu, Data Sedang DiUpdate.... </h5></div>";
            echo "<meta http-equiv='refresh' content='1;url=http://localhost/dailyfit/yoga.php'>";
        }