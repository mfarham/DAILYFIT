<?php
include "koneksi.php";
$query  = mysqli_query($koneksi,"SELECT * FROM konten where nmkonten = 'BODY BUILDING'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DAILY FIT - YOGA</title>
    <link rel="stylesheet" href="CSS.css">
</head>
<body>
    <nav>
        <div class="menu">
            <div class="logo">
                <a href="#">DailyFit</a>
            </div>
            <ul>
                <li><a href="Home Page.php">Home</a></li>
                <li class="dropdown">
                    <a href="javascript:void(0)" class="dropbtn">Program</a>
                    <div class="dropdown-content">
                        <a href="Yoga.php">YOGA</a>
                        <a href="BodyBuilding.php">BODY BUILDING</a>
                        <a href="Fitness.php">FITNESS</a>
                        <a href="Cardio.php">CARDIO</a>
                    </div>
                </li>
                <li><a href="shop.php">Shop</a></li>
                <li class="main-button"><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
    <script>
        function goBack() {
            window.history.back();
        }
    </script>
    <center><img src="body.png" width="100" height="70"></center>
    <?php 
	while($data = mysqli_fetch_array($query)){
        echo'<h1><center> BODY BUILDING</center></h1> 
        <p style="text-align:center">'.$data ["desckonten"].'                         
    
        </p>
        <center><iframe width="560" height="315" src='.$data ["vidio1"].' title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></center><br>
        <center><iframe width="560" height="315" src='.$data ["vidio2"].' title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></center><br>
    ';
    }
    ?>
</body>
</html>
