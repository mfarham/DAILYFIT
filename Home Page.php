<?php
include "session.php";
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="CSS.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
</head>
<body>
    <nav>
        <div class="menu">
            <div class="logo">
                <a href="#">DailyFit</a>
            </div>
            <ul>
                <li><a href="Home Page.html">Home</a></li>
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
    <div class="img"></div>
    <div class="center">
        <div class="title">
            <h6>work,harder, get stronger</h6></div>
        <div class="sub_title">
            <h2>easy with our <em>program</em></h2></div>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>Copyright &copy; 2022 DailyFit
                    
                    - Designed by <a rel="nofollow" href="#" class="tm-text-link" target="_parent">DailyFit Team</a></p>
                    
                    
                </div>
            </div>
        </div>
    </footer>
</body>
</html>