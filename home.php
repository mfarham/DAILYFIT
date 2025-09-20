<?php
include "session.php";
include "koneksi.php";
?>

<p align="center">
<body background="pink.jpeg">
Halo, selamat datang <b> <?php echo $_SESSION['username']; ?> </b> <br>
<center><b>WEFIT SPECIALITIES</b>
<p> DailyFit Fitness helps you get more active, improve your fitness level and your sports performance.:
</P>
<br> 1. 
    <a href="Yoga.html">YOGA</a>
</br>
<br> 2. 
    <a href="BodyBuilding.html">BODY BUILDING</a>
</br>
<br> 3. 
    <a href="Fitness.html">FITNESS</a>
</br>
<br> 4.
    <a href="Cardio.html">CARDIO</a>
</br>

<a href="logout.php"> <b> Logout </b> </a>

</p></center>