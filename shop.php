<?php
include "koneksi.php";
$query  = mysqli_query($koneksi,"SELECT * FROM produk");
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
				<li class="active"><a href="BELANJA.html">BELANJA</a></li>
				<li><a href="keranjang.html"><i class="fas fa-shopping-basket"></i></a></li>
			</ul>
		</div>
	</header>



	<!-- recomendasi -->
	<div class="rekomendasi">
		<h3>REKOMENDASI ALAT GYM DAN PERLENGKAPAN LAINNYA</h3>
	</div>

	<!-- beli beli -->
	<div class='gambar'>
	<?php 
	while($data = mysqli_fetch_array($query)){
		echo"<div class='foto'>
		<img src='file_upload/".$data['foto_produk']."'>
		<h2>".$data['nama_produk']."</h2>
		<p>".$data['harga_produk']."</p> <br>
		<a href='detail-barang.php?id_produk=".$data['id_produk']."'>Detail Produk</a><br><br><br>
		<a href=''>Beli Sekarang</a>
		</div>";
	}
	?>
	</div>
	<script type="text/javascript">
		$(document).ready(function() {
			$(".bg-loader").hide();
		})
	</script>
</body>
</html>