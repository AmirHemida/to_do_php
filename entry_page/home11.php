<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\main_header.php');session_start();?>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
      <ul class="navbar-nav mr-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="../home_page/main.php">Tasks</a>
        </li>
      </ul>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Logout</a>
        </li>
      </ul> 
  </div>
</nav>
<?php
$email =$_SESSION['email'];
?>
<div class="alert alert-secondary" role="alert">
  Your Name Is 
<?php
  $conn=mysqli_connect("localhost","root","","new_todo");
  $sql="SELECT `name` FROM `users` WHERE `email`='$email'";
  $result=mysqli_query($conn,$sql);
  $row= mysqli_fetch_row($result);
  mysqli_close($conn);
  echo $row[0];
?>
    <div class="d-flex  justify-content-end align-items-center ">
        <a class="btn btn-primary " href="edit/edit_name.php">Edit Name</a>
    </div>
</div>
<div class="alert alert-secondary" role="alert">
Your Email Is <?php echo $_SESSION['email'];?>
</div>
<div class="d-flex  justify-content-end align-items-center ">
        <a class="btn btn-primary " href="edit/edit_pass.php">Edit Password</a>
    </div>
<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\footer.php');?>