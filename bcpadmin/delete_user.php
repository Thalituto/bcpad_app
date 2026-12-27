<?php
session_start();
@include 'config.php';

  if(isset($_GET['delete'])){
   $id = $_GET['delete'];
   mysqli_query($cnx, "DELETE FROM admins WHERE id = $id");
   header("Location:admin_page.php");
exit;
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

<div class="container">


<div class="admin-product-form-container centered">

   <?php
      
      $select = mysqli_query($cnx, "SELECT * FROM admins WHERE id = '$id'");
      while($row = mysqli_fetch_assoc($select)){

   ?>
   
   <form action="" method="post" enctype="multipart/form-data">
      <h3 class="title">Etes vous s没r de supprimer</h3>
     
      <input type="submit" value="Oui" name="delete" class="btn">
      <a href="admin_page.php" class="btn">Non</a>
   </form>
   


   <?php }; ?>

   

</div>

</div>

</body>
</html>