<?php


function is_admin($email,$password,$role)
{
    global $db;
    $a = [
        'email'     =>  $email,
        'password'  => $password,
        'role' =>$role
        
    ];
    $sql = "SELECT * FROM admins WHERE email = :email AND password = :password";
    
    
    $req = $db->prepare($sql);
    $req->execute($a);
    $exist = $req->rowCount($sql);
    return $exist;
}
