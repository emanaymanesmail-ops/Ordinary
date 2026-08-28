<?php
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['theme'])){
 $theme =$_POST['theme'];
 setcookie('user_theme', $theme, time() + 86400, "/" );
 header("Location: " . $_SERVER['PHP_SELF']);
 exit();
}

$_current_theme =isset($_COOKIE['user_theme']) ? $_COOKIE['user_theme'] : 'white'
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SKIN GLOW</title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body style="background-color:<?php echo $_current_theme;?>; color: <?php echo($_current_theme == 'black') ? 'white' :'black';?>">
