<?php
session_start();
@include 'config.php';

$id = $_GET['edit'];

if(isset($_POST['update_post'])){

   $title =  htmlentities(trim($_POST['title']));
   $content =  htmlentities(trim($_POST['content']));
   

   if(empty($title) || empty($content)){
      $messages[] = 'please fill out all!';    
   }else{

      $update_data = "UPDATE posts SET title='$title',content='$content'  WHERE id = '$id'";
      $upload = mysqli_query($cnx, $update_data);
      header('location:admin_page.php');

   }
};

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="css/admin_style.css">




</head>
<body>

<?php
header('Content-Type: text/html; charset=UTF-8');
   if(isset($messages)){
      foreach($messages as $message){
         echo '<span class="message">'.$message.'</span>';
      }
   }
?>

<div class="container">


<div class="admin-product-form-container centered">

   <?php
      
      $select = mysqli_query($cnx, "SELECT * FROM posts WHERE id = '$id'");
      while($row = mysqli_fetch_assoc($select)){

   ?>
   
   <form action="" method="post" enctype="multipart/form-data">
      <h3 class="title">Modifié l'article</h3>
      <input type="text" class="box" name="title" value="<?php echo $row['title']; ?>" placeholder="titre">
     <textarea id="content" name="content" class="box"><?php echo $row['content']; ?></textarea>
      <input type="submit" value="update post" name="update_post" class="btn">
      <a href="admin_page.php" class="btn">go back!</a>
   </form>
   


   <?php }; ?>

   

</div>

</div>

</body>
</html>