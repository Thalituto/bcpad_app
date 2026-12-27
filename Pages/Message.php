<?php

$conn=mysqli_connect("localhost","root","","bcpaddatabase"); 
if(!$conn){


    die("connection failed".mysqli_connect_error());
}

?>


<?php


if(isset($_POST['submit'])) {
    $username = strip_tags(trim($_POST['name']));
    $email = strip_tags(trim($_POST['email']));
    $motif = strip_tags(trim($_POST['motif']));
    $message=$_POST['message'];
    if ($username && $email && $motif && $message ) {

        $sql = "insert into messages(nom,email ,motif,message)

values ('$username','$email','$motif','$message')";
        $result = $conn->query($sql);

    } else  { };
}
header("location:../index.php?page=contact");


