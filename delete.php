<?php
    include "koneksi.php";
    $id = $_GET['id_produk'];
    $ambilData = mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk='$id'");
    echo "<meta http-equiv='refresh' content='1;url=http://localhost/dailyfit/produk.php'>";
?>