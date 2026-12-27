<?php
if(isset($_POST) && isset($_POST['message']) && isset($POST['name']) isset($POST['email']) isset($POST['motif']))
{
    
    extract($_POST);
    
    if(!empty($message) && !empty($name) && !empty(email) && !empty($motif)){
        
        echo $message;
    }
}

