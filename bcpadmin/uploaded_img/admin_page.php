
<?php
session_start();
@include 'config.php';

$id=$_SESSION['id'];

if(!isset($id)){
   header('location:login.php');
};
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
    <title>BCPAD</title>
</head>
<body>
    
<?php
include "admin_header.php";
include "admin_product.php";
?>
    
</body>
</html>
