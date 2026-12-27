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


<?php include "admin_header.php";?>
<body>
<?php
header('Content-Type: text/html; charset=UTF-8');
  if(isset($_GET['delete'])){
   $id = $_GET['delete'];
   mysqli_query($cnx, "DELETE FROM admins WHERE id = $id");
   header("Location:admin_page.php");
exit;
};
?>


<div class="container">
        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    

   <?php $select = mysqli_query($cnx, "SELECT * FROM admins");?>
                    <div class="col-sm-8"><h2>Gestion compte admin <b>BCPAD</b></h2></div>
                    <div class="col-sm-4">
                        <a href="register.php"><button type="button" class="btn btn-info add-new"><i class="fa fa-plus"></i> Add New</button></a>
                    </div>
                </div>
            </div>
         
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                 <?php while($row = mysqli_fetch_assoc($select)){ ?>
                <tbody>
                    <tr>
                        <td><?php echo $row['name'];?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['role']; ?></td>
                        <td>
						
                            <a class="edit" title="Edit" data-toggle="tooltip"><i class="material-icons"></i></a>
                            <a href="delete_user.php?delete=<?php echo $row['id']; ?>" class="delete" title="Delete" data-toggle="tooltip"><i class="material-icons"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                   
                    
                </tbody>
            </table>
        </div>
    </div>    


   </body>
</html>