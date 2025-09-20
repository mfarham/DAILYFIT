<?php
include "koneksi.php";
$id_produk = $_GET ["id_produk"];
$query  = mysqli_query($koneksi,"SELECT * FROM produk where id_produk = '$id_produk'");
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="uf-8">
	<meta charset="viewport" content="width=device-width, intial-scale=1">
	<title>DailyFit store</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css" integrity="sha512-1PKOgIY59xJ8Co8+NE6FZ+LOAZKjy+KY8iq0G4B3CyeY6wYHN3yt9PW0XpSriVlkMXe40PTKnXrLnZ9+fkDaog==" crossorigin="anonymous" />
	<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
</head>
<body>
	<!-- loader -->
	<div class="bg-loader">
		<div class="loader"></div>
	</div>

	<!-- header -->

	<header>
		<div class="container">
			<h1><a href="index.html">Dailyfit store</a></h1>
			<ul>
				<li><a href="Home Page.php">Home</a></li>
				<li class="active"><a href="shop.php">Back</a></li>
				<li><a href=""><i class="fas fa-shopping-basket"></i></a></li>
			</ul>
		</div>
	</header>



	<!-- recomendasi -->
	<div class="rekomendasi">
		<h3></h3>
	</div>
<body>
    <?php 
	while($data = mysqli_fetch_array($query)){
        $foto = $data['foto_produk'];
        $nm_produk = $data['nama_produk'];
        $harga_produk = $data['harga_produk'];
        $detail_produk = $data['deskripsi_produk'];
	}
	?>
    <h2><?php echo $nm_produk ;?></h2>
 
    <table>
        <tr>
            <td>
                <!--untuk gambar produk-->
                <img src="file_upload/<?php echo $foto ;?>" width="265">
            </td>
            <td>
                <!--untuk deksripsi produk-->
                <h3>Deskripsi Produk:</h3>
                <p><?php echo $detail_produk ;?>
                <h3>Harga Rp. <?php echo $harga_produk ?></h3>
            </td>
        </tr>
    </table>
 
</body>
</html>