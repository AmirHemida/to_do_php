<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\main_header.php');session_start(); ?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
      <ul class="navbar-nav mr-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="../entry_page/home11.php">Home</a>
        </li>
      </ul>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="../entry_page/logout.php">Logout</a>
        </li>
      </ul> 
  </div>
</nav>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class="row">  
          <?php if (isset($_SESSION['t_errors'])):?>
        <?php foreach($_SESSION['t_errors'] as $error):?>
        <div class="alert alert-danger text-center" role="alert">
            <?php echo $error;  ?>
        </div>
        <?php endforeach; unset($_SESSION['t_errors']); endif;?>
            <div class="col-8 mx-auto">
                <form action="handel_main.php?id=
                <?php 
                    $EMAIL= $_SESSION['email'];
                    $conn=mysqli_connect("localhost","root","","new_todo");
                    $sql="SELECT `id` FROM `users` WHERE `email`='$EMAIL'";
                    $result=mysqli_query($conn,$sql);
                    $row= mysqli_fetch_row($result);
                    mysqli_close($conn);
                    $id=$row[0];
                    echo $row[0];
                ?>
 " method="POST" class="form border p-2 my-5">
                    <input type="text" name="taskname" class="form-control my-3 border border-success" placeholder="add new todo">
                    <input type="submit" value="Add" class="form-control btn btn-primary my-3 " placeholder="add new todo">
                </form>
            </div>
            <div class="col-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Task</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $task="task                ".$id;
                            $conn=mysqli_connect("localhost","root","","new_todo");
                            $sql="SELECT * FROM `$task`";
                            $result=mysqli_query($conn,$sql);
                            mysqli_close($conn);
                            $i=1;
                            while($row=mysqli_fetch_assoc($result)):
                        ?>
                        
                            <tr>
                                <td><?php echo $i++;?></td>
                                <td> <?php echo $row['taskname'];?></td>
                                <td>
                                    <a href="delete.php?table_id=<?php echo $id; ?>&task_id=<?php echo $row['id']; ?>" class="btn btn-danger"><i class="fa-solid fa-trash-can"></i> </a>
                                    <a href="edit.php?table_id=<?php echo $id; ?>&task_id=<?php echo $row['id']; ?>" class="btn btn-info"><i class="fa-solid fa-edit"></i> </a>
                                </td>
                            </tr>
                            <?php endwhile;?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="script.js"></script>
</body>

</html>
<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\footer.php');?>