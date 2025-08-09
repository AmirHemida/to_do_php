<?php 
session_start();
include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\validations.php');
$l_errors=[];
if($_SERVER['REQUEST_METHOD']== 'POST')
{
    $email=filter_var(trim(htmlentities($_POST['email'])),FILTER_VALIDATE_EMAIL);
    if($email==NULL)
    {
        $l_errors[]="Undefined email";
    }
    $password=htmlentities($_POST['password']);
    if (empty($password))
    {
        $l_errors[]="please Put the password";
    }
    if(checkpass($password)!= NULL)
    {
            $l_errors[]=checkpass($password);
    }
}
else
{
    $l_errors[]="Method not exists";
}
if ($l_errors==NULL)
{
    $password=sha1($password);
    $conn=mysqli_connect("localhost","root","","new_todo");
    $sql="SELECT * FROM `users` WHERE `email`='$email'";
    $result=mysqli_query($conn,$sql); 
    $row = mysqli_fetch_row($result);
    mysqli_close($conn);
    if ($row==NULL)
    {       
        $l_errors[]="This Email Not Exists Please Signup";
        $_SESSION['l_errors']=$l_errors;
        header("location: ../login.php");
    }
    else
    {
        if($row[2]==$password)
        {
            $_SESSION['name']=$name;
            $_SESSION['email']=$email;
            header("location:../home11.php");
        }
        else 
        {
            $l_errors[]= "Password Not correct";
            $_SESSION['l_errors']=$l_errors;
            header("location: ../login.php");

    
        }
    }
}
else
{
    $_SESSION['l_errors']=$l_errors;
    header("location: ../login.php");
}
