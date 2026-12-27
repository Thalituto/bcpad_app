<?php
session_start();
 @include "config.php";

if(isset($_SESSION['role'])){
    if($_SESSION['role']=='admin'){
      header('location:dashboard_admin.php');

    }else{
      header('location:dashboard_modo.php');
    }



}elseif(isset($_POST['submit'])){

    $email=mysqli_real_escape_string($cnx,$_POST['email']);
    $password=mysqli_real_escape_string($cnx,$_POST['password']);


   $users= mysqli_query($cnx,"select * from admins where password='$password' and email='$email'") or die('failed query select user');
   if(mysqli_num_rows($users)>0){
       $row=mysqli_fetch_assoc($users);
       $role=$row['role'];
       if($role=='modo'){
           $_SESSION['email']=$row['email'];
           $_SESSION['id']=$row['id'];
           $_SESSION['name']=$row['name'];
           $_SESSION['role']=$row['role'];
            
             header('location:dashboard_modo.php');
    
       }
       else{
        $_SESSION['email']=$row['email'];
        $_SESSION['id']=$row['id'];
        $_SESSION['name']=$row['name'];
        $_SESSION['role']=$row['role'];
       header('location:dashboard_admin.php');
       }
   }
   
   else{ }
   }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    
    <meta http-equiv="X-UA-Compatible" content="IE=edge" charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>BCPAD LOGIN</title>
   <style>
       h2{
           margin-bottom:20px;
           text-size:60px;   
       }
       
       
   </style>
</head>
<body>
    <div class="form-container">
        <form action="" method="post">
            <h2> BCPAD ESPACE ADMIN </h2>

            <h3>Connectez-vous</h3>
            
            <input class="box"  type="text" name="email" placeholder="Enter your email" required>
            <input class="box"  type="password" name="password" placeholder="Enter your password" required>
           
            <input class="btn" type="submit" name="submit" value="Login">
             


        </form>
    </div>
    
</body>
</html>