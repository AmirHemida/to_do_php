<?php 
    session_start();
    unset($_SESSION['name']);
    unset($_SESSION['email']);
    unset($_SESSION['task']);
    header("location: login.php");
?>