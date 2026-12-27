<?php
session_start();
include 'config.php';
$id = $_SESSION['id'];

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
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
    <link rel="stylesheet" href="css/sett.css">
  
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.1/css/all.min.css" integrity="sha256-2XFplPlrFClt0bIdPgpz8H7ojnk10H69xRqd9+uTShA=" crossorigin="anonymous" />
    <title>BCPAD</title>
  <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<!------ Include the above in your HEAD tag ---------->

<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round|Open+Sans">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>
<body>
    <?php include "admin_header.php";?>
<?php
header('Content-Type: text/html; charset=UTF-8');
  if(isset($_GET['delete'])){
   $id = $_GET['delete'];
   mysqli_query($cnx, "DELETE FROM posts WHERE id = $id");
   header("Location:admin_page.php");
exit;
};




   $select = mysqli_query($cnx, "SELECT * FROM posts ORDER BY date desc");
   
   ?>
   <div class="container">
        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    

                    <div class="col-sm-8"><h2> Articles publié</h2></div>
                    <div class="col-sm-4">
                        <a href="admin_page.php"><button type="button" class="btn btn-info add-new"><i class="fa fa-plus"></i> Add New</button></a>
                    </div>
                </div>
            </div>
         
            <table class="table table-bordered">
                <thead>
                    <tr>
                         <th>image</th>
            <th>Titre</th>
            <th>Contenu</th>
            <th>Auteur</th>
            <th>Date</th>
            <th>action</th>
                    </tr>
                </thead>
                 <?php while($row = mysqli_fetch_assoc($select)){ ?>
                <tbody>
                    <tr>
                    <td><img src="../img/posts/<?php echo $row['image']; ?>" height="100" alt=""></td>
                        <td><?php echo $row['title'];?></td>
                        <td><?= substr(nl2br($row['content']),0,50) ?>...</td>
                        <td><?php echo $row['writer']; ?></td>
                        <td><?php echo $row['date']; ?></td>
                        <td>
						 <a href="delete_artic.php?delete=<?php echo $row['id']; ?>" class="delete" title="Delete" data-toggle="tooltip"><i class="material-icons"></i></a>
                            <a href="update_product.php?edit=<?php echo $row['id']; ?>" class="edit" title="Edit" data-toggle="tooltip"><i class="material-icons"></i></a>
                           
                        </td>
                    </tr>
                    <?php } ?>
                   
                    
                </tbody>
            </table>
        </div>
    </div>    

  
  
   
   </body>
</html>