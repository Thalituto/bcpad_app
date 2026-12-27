<?php
session_start();
include 'config.php';

$id = $_SESSION['id'];
$role=$_SESSION['role'];
if(!isset($id)){
   header('location:login.php');
};

if($_SESSION['role']!=='admin'){
     header('location:login.php');
}


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    
    <meta http-equiv="X-UA-Compatible" content="IE=edge" charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
  <link rel="stylesheet" href="css/admin_style.css">
    <link rel="stylesheet" href="css/dashboard.css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <title>BCPAD</title>
</head>
<body>
<body>
  <?php include "admin_header.php";?>
  

  <div class="content-wrapper">
      <h1 class="heading">Bienvenue </h1><h1 class="heading">M. <?php echo $_SESSION['name']?></h1>
    <div class="container-fluid">
      <div class="row">

      <!-- Icon Cards-->
        <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-2 mt-4">
            <div class="inforide">
              <div class="row">
                <div class="col-lg-3 col-md-4 col-sm-4 col-4 rideone">
                    <img src="">
                </div>
                <?php $nbrP = mysqli_query($cnx, 'SELECT COUNT(*) FROM posts');
                foreach($nbrP as $a){
                    $Ar=$a['COUNT(*)'];
                }
                ?>
                <div class="col-lg-9 col-md-8 col-sm-8 col-8 fontsty">
                    <h4>Articles publiés</h4>
                    <h2><?php echo $Ar;?></h2>
                </div>
              </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-2 mt-4">
            <div class="inforide">
              <div class="row">
                <div class="col-lg-3 col-md-4 col-sm-4 col-4 ridetwo">
                    <img src="">
                </div>
                <?php $nbrModo = mysqli_query($cnx, 'SELECT COUNT(*) FROM admins where role="modo"');
                foreach($nbrModo as $m){
                    $Mod=$m['COUNT(*)'];
                }
                ?>
                <div class="col-lg-9 col-md-8 col-sm-8 col-8 fontsty">
                    <h4>Modérateurs</h4>
                    <h2><?php echo $Mod;?></h2>
                </div>
              </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-2 mt-4">
            <div class="inforide">
              <div class="row">
                <div class="col-lg-3 col-md-4 col-sm-4 col-4 ridethree">
                    <img src="">
                </div>
                 <?php $nbrAdmin = mysqli_query($cnx, 'SELECT COUNT(*) FROM admins where role="admin"');
                foreach($nbrAdmin as $ad){
                    $Adm=$ad['COUNT(*)'];
                }
                ?>
                <div class="col-lg-9 col-md-8 col-sm-8 col-8 fontsty">
                    <h4>Administrateurs</h4>
                    <h2><?php echo $Adm;?></h2>
                </div>
              </div>
            </div>
        </div>

    </div>
  </div>
  
   
</div>
  
</body>
 
</html>