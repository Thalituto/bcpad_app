<?php
include "config.php";
if(isset($_POST['submit'])){
    $name= mysqli_real_escape_string($cnx,$_POST['name']);
    $email=mysqli_real_escape_string($cnx,$_POST['email']);
    $password=mysqli_real_escape_string($cnx,$_POST['password']);
    $cpassword=mysqli_real_escape_string($cnx,$_POST['cpassword']);
    $role=$_POST['role'];

   $users= mysqli_query($cnx,"select * from admins where email='$email'") or die('failed query select user');
   if(mysqli_num_rows($users)>0){
       $messages[]="cet utilisateur existe déja !";
   }else{
       if($password!=$cpassword){
           $messages[]="confirmation du mot de passe echoué !";
       }else{
mysqli_query($cnx,"insert into admins values(0,'$name','$email','$password','$role')") or die('query insert user failed !');
$message[]="user successfully registred !";

header('location:login.php');

       }
   }


}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/fontawesome/css/all.min.css"/>
    <title>BCPAD AD</title>
</head>
<body>
    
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
    <div class="form-container">
        <form action="" method="post">
            <h3>Register now</h3>
            <input class="box" type="text" name="name" placeholder="Enter your name" required>
            <input class="box"  type="text" name="email" placeholder="Enter your email" required>
            <input class="box"  type="password" name="password" placeholder="Enter your password" required>
            <input class="box"  type="password" name="cpassword" placeholder="Confirme your password" required>

            <select class="box"  name="role">
                <option value="admin">admin</option>
                <option value="modo">modo</option>
            </select>

           
        
            <input class="btn" type="submit" name="submit" value="Register now">
            <p>already have an account ? <a href="login.php">login now</a></p>



        </form>
    </div>
    
</body>
</html>