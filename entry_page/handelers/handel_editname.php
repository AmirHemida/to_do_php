<?php 
session_start();
include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\validations.php');
$id=$_GET['id'];
$_SESSION['user_id']=$id;
$en_errors=[];
if($_SERVER['REQUEST_METHOD']== 'POST')
{
    $e_name=trim(htmlentities($_POST['edit_name']));
    if(strlen($e_name)<3)
    {
        $en_errors[]="Name Must Be Greater Than 2 Chars";
    }
    else if(strlen($e_name)>20)
    {
        $en_errors[]="Name Must Be Less Than 20 Chars";
    }
}
else
{
    $en_errors[]="Method not exists";
}
if ($en_errors==NULL)
{
    $conn=mysqli_connect("localhost","root","","new_todo");
    $sql="UPDATE `users` SET `name`='$e_name'WHERE `id`='$id'";
    $result=mysqli_query($conn,$sql); 
    mysqli_close($conn);
header("location: ../home11.php");
}
else
{
    $_SESSION['en_errors']=$en_errors;
    header("location: ../edit/edit_name.php");
}