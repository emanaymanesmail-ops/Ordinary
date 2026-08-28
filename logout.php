<?php
session_start();
include 'helper/helper.php';

session_destroy();
redirect('login.php');
die;


?>