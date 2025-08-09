<?php 
session_start();
include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\validations.php');
$r_errors=[];
if($_SERVER['REQUEST_METHOD']== 'POST')
{
    $name=trim(htmlentities($_POST['name']));
    if(strlen($name)<3)
    {
        $r_errors[]="Name Must Be Greater Than 2 Chars";
    }
    else if(strlen($name)>20)
    {
        $r_errors[]="Name Must Be Less Than 20 Chars";
    }
    $email=filter_var(trim(htmlentities($_POST['email'])),FILTER_VALIDATE_EMAIL);
    if($email==NULL)
    {
        $r_errors[]="Enter a Real Email";
    }
    $password=htmlentities($_POST['password']);
    if (empty($password))
    {
        $r_errors[]="please Put the password";
    }
    if(checkpass($password)!= NULL)
    {
            $r_errors[]=checkpass($password);
    }
    $confirmpassword=htmlentities($_POST['confirmpassword']);
    if($confirmpassword!=$password)
    {
        $r_errors[]="Confirm Password Doesn't Match Password";
    }

}
else
{
    $r_errors[]="Method not exists";
}
if ($r_errors==NULL)
{
    $password=sha1($password);

    $conn=mysqli_connect("localhost","root","");
    $sql="CREATE DATABASE IF NOT EXISTS `new_todo`";
    $result=mysqli_query($conn,$sql);
    mysqli_close($conn);

    $conn=mysqli_connect("localhost","root","","new_todo");
    $sql="CREATE TABLE IF NOT EXISTS `users`(
    `name`  varchar(100),
    `email` varchar(500) ,
    `password`varchar(500),
    `id` INT PRIMARY KEY AUTO_INCREMENT
    )";
    $result=mysqli_query($conn,$sql);
    mysqli_close($conn);
    $conn=mysqli_connect("localhost","root","","new_todo");
    $sql="SELECT * FROM `users` WHERE `email`='$email'";
    $result=mysqli_query($conn,$sql); 
    $row = mysqli_fetch_row($result);
    mysqli_close($conn);
    if ($row==NULL)
    {       
        $_SESSION['name']=$name;
        $_SESSION['email']=$email;
        header("location:../home11.php");
        $conn=mysqli_connect("localhost","root","","new_todo");
        $sql="INSERT INTO `users` (`name`, `email`, `password`) VALUES ('$name','$email','$password')";
        $result=mysqli_query($conn,$sql);
        mysqli_close($conn);
    }
    else
    {
        $r_errors[]="This Email Had An Account Please login";
        $_SESSION['r_errors']=$r_errors;
        header("location: ../register.php");
    }
}
else
{
    $_SESSION['r_errors']=$r_errors;
    header("location: ../register.php");
}