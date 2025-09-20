<?php
session_start();
include "koneksi.php";
?>

<link rel="stylesheet" href="css login.css">
<div class="container">
    <div class="left">
      <div class="header">
        <h2 class="animation a1">Login</h2>
        <h4 class="animation a2">Welcome back please enter your details.</h4>
      </div>
      <form action="" method="POST">
      <div class="form">
        
        <input type="text" class="form-field animation a3" placeholder="Email" name="username" >
        <input type="password" class="form-field animation a4" placeholder="Password" name="password">
        <p class="animation a5"><a href="#">Forgot Password</a></p>
        
        <input type="submit" value="Login" class = "login" name="proseslog">
        
      </div>
      </form>
    </div>
    <div class="right"></div>
  </div>

  <?php
if(isset($_POST['proseslog'])){
    $sql = mysqli_query($koneksi, "select * from user where username = '$_POST[username]'
    and password = '$_POST[password]'");

    $cek = mysqli_num_rows($sql);
    if($cek > 0){
        $_SESSION['username'] = $_POST['username'];

        echo "<meta http-equiv=refresh content=0;URL='Home%20Page.php'>";
    }else{
        echo "<p align=center><b> Username dan Password salah ! </b></p>";
        echo "<meta http-equiv=refresh content=2;URL='login.php'>";
    }    
}

?>