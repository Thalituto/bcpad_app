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
    <link rel="stylesheet" href="css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
    <title>BCPAD</title>
</head>
<body>
    
<?php
include "admin_header.php";

header('Content-Type: text/html; charset=UTF-8');
if(isset($_POST['add_post'])){
   
   $title =htmlentities(trim($_POST['title']));
   $content = htmlentities(trim($_POST['content']));
   $writer =htmlentities(trim( $_SESSION['email']));
   $post_image = $_FILES['post_image']['name'];
   $product_image_tmp_name = $_FILES['post_image']['tmp_name'];
   $product_image_folder = '../img/posts/'.$post_image;

   if(empty($title) || empty($content) || empty($writer) || empty($post_image)){
      
      $message[] = 'please fill out all';
   }else{
      $insert = "INSERT INTO posts(title,content,writer, image,date,posted) VALUES('$title','$content','$writer','$post_image',NOW(),1)";
      $upload = mysqli_query($cnx,$insert);
      if($upload){
         move_uploaded_file($product_image_tmp_name, $product_image_folder);
         $messages[] = 'Article successfully';
          header('location:admin_page.php');
      }else{
         $messages[] = 'could not add the product';
      }
   }
   
};


?>

<?php
if(isset($messages)){
   foreach($messages as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>
   
<div class="container">
 <?php
      $select_user = mysqli_query($cnx, "SELECT * FROM `admins` WHERE id = '$id'") or die('query failed select 2');
      if(mysqli_num_rows($select_user) > 0){
         $fetch_user = mysqli_fetch_assoc($select_user);
      };
   ?>



   <div class="admin-product-form-container">

      <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
         <h3>Nouvel article</h3>
         <input type="text" placeholder="titre" name="title" class="box">

         <textarea id="content" name="content" class="box"> </textarea>

         
         <input type="file" accept="image/png, image/jpeg, image/jpg" name="post_image" class="box">
         <input type="submit" class="btn" name="add_post" value="poster">

        
      </form>


   </div>

  
 
</div>




?>
    


<div class="container">
    <div class="user-profile">

   <?php
      $select_user = mysqli_query($cnx, "SELECT * FROM `admins` WHERE id = '$id'") or die('query failed select 2');
      if(mysqli_num_rows($select_user) > 0){
         $fetch_user = mysqli_fetch_assoc($select_user);
      };
   ?>

 

</div>

<div class="user-profile">



</div>



</div>

</body>
</html>

