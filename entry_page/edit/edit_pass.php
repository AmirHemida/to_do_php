<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\main_header.php');session_start();?>

<form id="registration-form" action="../handelers/handel_edit_pass.php?id=<?php 
   $EMAIL= $_SESSION['email'];
  $conn=mysqli_connect("localhost","root","","new_todo");
  $sql="SELECT `id` FROM `users` WHERE `email`='$EMAIL'";
  $result=mysqli_query($conn,$sql);
  $row= mysqli_fetch_row($result);
  mysqli_close($conn);
  echo $row[0];
 ?>" method="post">
    <div class="container">
        <?php if (isset($_SESSION['ep_errors'])):?>
        <?php foreach($_SESSION['ep_errors'] as $error):?>
        <div class="alert alert-danger" role="alert">
            <?php echo $error;  ?>
        </div>
        <?php endforeach; unset($_SESSION['ep_errors']); endif;?>
        <div class="mb-3">
            <label for="oldpass" class="form-label">Enter Old Password</label>
            <input type="password" name="oldpass" class="form-control" id="oldpass" >
        </div>
        <div class="mb-3">
            <label for="newpass" class="form-label">New Password</label>
            <input type="password" name="newpass" class="form-control" id="newpass" >
        </div>
        <div class="mb-3">
            <label for="conpass" class="form-label">Confirm Password</label>
            <input type="password" name="conpass" class="form-control" id="conpass" >
        </div>
    <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\footer.php');?>