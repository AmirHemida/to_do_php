<?php
session_start(); 

include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\validations.php');
$t_errors=[];
if($_SERVER['REQUEST_METHOD']== 'POST')
{
    $taskname=trim(htmlentities($_POST['taskname']));
    if(strlen($taskname)<3)
    {
        $t_errors[]="Task Must Be Greater Than 2 Chars";
    }
}
else
{
    $t_errors[]="Method not exists";
}
if ($t_errors==NULL)
{
    $task="task". $_GET['id'];
    $_SESSION['task'] =$task;
    $conn=mysqli_connect("localhost","root","","new_todo");
    $sql="CREATE TABLE IF NOT EXISTS `$task`(
    `taskname`  varchar(100),
    `id` INT PRIMARY KEY AUTO_INCREMENT
    )";
    $result=mysqli_query($conn,$sql);
    mysqli_close($conn);

    $conn=mysqli_connect("localhost","root","","new_todo");
    $sql="INSERT INTO `$task` (`taskname`) VALUES ('$taskname')";
    $result=mysqli_query($conn,$sql);
    mysqli_close($conn);
    header("location:main.php");
}
else
{
    $_SESSION['t_errors']=$t_errors;
    header("location:main.php");
}
?>