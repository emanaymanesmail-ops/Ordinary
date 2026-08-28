<?php
session_start();
require_once '../helper/helper.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $errors = [];

    if(empty($email)){
        $errors[] = "email is required";
    }elseif(!emailVal($email)){
        $errors[] = "please type a valid email";
    }

    if(empty($password)){
        $errors[] = "password is required";
    }

    if(empty($errors)){
        $users_file = fopen("../database/users.csv", "r");
        $usersFound = false;
        $loggedInUser = [];

        while(($row = fgetcsv($users_file)) !== false){
            $storedName = $row[0];
            $storedEmail = $row[1];
            $storedPassword = $row[2];

            if($storedEmail === $email && $storedPassword === sha1($password)){
                $usersFound = true;
                $loggedInUser = [$storedName, $storedEmail];
                break;
            }
        }
        fclose($users_file);

        if($usersFound){
            $_SESSION['auth'] = $loggedInUser;

            if($email === 'emanaymanesmail@gmail.com'){ 
                $_SESSION['role'] = 'admin';
            } else {
                $_SESSION['role'] = 'user';
            }

            redirect("../product.php");
            die();
        }else{
            $_SESSION['errors'] = ["credentials invalid"];
            redirect("../login.php");
            die();
        }
    }else{
        $_SESSION['errors'] = $errors;
        redirect("../login.php");
        die();
    }
}else{
    echo "not supported method";
}
?>