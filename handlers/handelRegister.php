<?php
session_start();
include '../helper/helper.php';

$errors = [];

if($_SERVER['REQUEST_METHOD'] == "POST"){
          
    foreach($_POST as $key => $value){
        $$key = trim(htmlentities($value));
    }

    if(!requiredVal($name)){
        $errors[] = "name is required";
    }elseif(!minVal($name, 3)){
        $errors[] = "name must be greater than 3 chars";
    }elseif(!maxVal($name, 25)){
        $errors[] = "name must be smaller than 25 chars";
    }

    if(!requiredVal($email)){
        $errors[] = "email is required";
    }elseif(!emailVal($email)){
        $errors[] = "please type a valid email";
    }

    if(!requiredVal($password)){
        $errors[] = "password is required";
    }elseif(!minVal($password, 6)){
        $errors[] = "password must be greater than 6 chars";
    }elseif(!maxVal($password, 20)){
        $errors[] = "password must be smaller than 20 chars";
    }

    if(empty($errors)){
        $users_file = fopen("../database/users.csv", "a");
        $data = [$name, $email, sha1($password)];
        fputcsv($users_file, $data);
        fclose($users_file); 
        $_SESSION['auth'] = [$name,$email];
        redirect("../index.php");
        die();
        
    }else{
        $_SESSION['errors'] = $errors;
        redirect("../register.php");
        die();
    }

}else{
    echo "not supported method";
}
?>