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
<div class="header">
<div class="flex">
<a href="dashboard_admin.php" class="logo">Admin<span>Page</span></a>
<nav class="navbar">
    <a href="dashboard_admin.php">Dashboard</a>
    <a href="admin_page.php">Postes</a>
    <a href="list_articles.php">List articles</a>
    <a href="Settings.php">Settings</a>

</nav>
<div class="icons">
<div id="menu-btn" class="fa-solid fa-bars"></div>
<div id="user-btn" class="fa-solid fa-user"></div>  
</div>

 <div class="account-box">
 
 <p>username : <span><?php echo $_SESSION['name']?></span></p>
 <p>email : <span><?php echo $_SESSION['email']?></span></p>
         <a href="logout.php" class="delete-btn">logout</a>
        
 </div>
</div>


</div>

<script src="js/script.js"></script>