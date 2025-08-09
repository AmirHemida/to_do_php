<?php 
//echo ;
$task_id =$_GET['task_id'];
session_start(); 

include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\validations.php');
$t_errors=[];
if($_SERVER['REQUEST_METHOD']== 'POST')
{
    $taskedit=trim(htmlentities($_POST['taskedit']));
    if(strlen($taskedit)<3)
    {
        $t_errors[]="Edit Task Must Be Greater Than 2 Chars";
    }
}
else
{
    $t_errors[]="Method not exists";
}
if ($t_errors==NULL)
{
    $task="task                ".$_GET['table_id'];

    $conn=mysqli_connect("localhost","root","","new_todo");
    $sql="UPDATE `$task` SET `taskname` = '$taskedit' WHERE `$task`.`id` = $task_id";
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