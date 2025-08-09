<?php 
    $table_id= "task                ".$_GET['table_id'];
    $task_id= $_GET['task_id'];

    $conn=mysqli_connect("localhost","root","","new_todo");
    $sql="DELETE FROM `$table_id` WHERE `$table_id`.`id` = $task_id";
    $result=mysqli_query($conn,$sql);
    header("location:main.php");
?>