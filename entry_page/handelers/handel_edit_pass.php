<?php 
session_start();
include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\validations.php');
$id=$_GET['id'];
$ep_errors=[];
if($_SERVER['REQUEST_METHOD']== 'POST')
{
    $old_password=htmlentities($_POST['oldpass']);
    if (empty($old_password)||checkpass($old_password)!= NULL)
    {
        $r_errors[]="please Put Correct password";
    }
    $conn=mysqli_connect("localhost","root","","new_todo");
    $sql="SELECT `password` FROM `users`WHERE `id`='$id'";
    $result=mysqli_query($conn,$sql); 
    $row = mysqli_fetch_row($result);
    mysqli_close($conn);
    echo sha1($row[0])."<br>";
    echo sha1($old_password);
    if($row[0]==sha1($old_password))
    {
        $new_password=htmlentities($_POST['newpass']);
        if (empty($new_password))
        {
            $ep_errors[]="please Put the password";
        }
        if(checkpass($new_password)!= NULL)
        {
                $ep_errors[]=checkpass($new_password);
        }
        $con_password=htmlentities($_POST['conpass']);
        if (empty($con_password)||checkpass($con_password)!= NULL)
        {
            $ep_errors[]="please Put Correct confirm password";
        }
        if($con_password!=$new_password)
        {
            $ep_errors[]="confirm password not correct";
        }
    }
    else
    {
        $ep_errors[]="password not correct";
    }

}
else
{
    $ep_errors[]="Method not exists";
}
if ($ep_errors==NULL)
{
    $con_password=sha1($con_password);
    $conn=mysqli_connect("localhost","root","","new_todo");
    $sql="UPDATE `users` SET `password`='$con_password'WHERE `id`='$id'";
    $result=mysqli_query($conn,$sql); 
    mysqli_close($conn);
    header("location: ../home11.php");
}
else
{
    $_SESSION['ep_errors']=$ep_errors;
    header("location: ../edit/edit_pass.php");
}