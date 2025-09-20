<?php
include "koneksi.php";
$query  = mysqli_query($koneksi,"SELECT * FROM produk");
?>
<body background="pink.jpeg">
<form action="" method="post">
    <center><img src="trolley.png" width="100" height="70"></center>
    <center><h2>KATALOG PRODUK</h2></center>
    <table border="1" cellpadding="0" cellspacing="0">
        <tr>
            <th>Id Produk</th>
            <th>Nama Produk</th>
            <th>Harga Produk</th>
            <th>Berat Produk</th>
            <th>Foto Produk</th>
            <th>Deskripsi</th>
        </tr>
        <?php if(mysqli_num_rows($query)>0){ ?>
        <?php
            $no = 1;
            while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td><?php echo $data["id_produk"];?></td>
            <td><?php echo $data["nama_produk"];?></td>
            <td><?php echo $data["harga_produk"];?></td>
            <td><?php echo $data["berat_produk"];?></td>
            <td><?php echo $data["foto_produk"];?></td>
            <td><?php echo $data["deskripsi_produk"];?></td>
        </tr>
        <?php $no++; } ?>
        <?php } ?>
    </table>
</form>