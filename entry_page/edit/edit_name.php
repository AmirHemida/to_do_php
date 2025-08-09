<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\main_header.php');session_start();?>

<form id="registration-form" action="../handelers/handel_editname.php?id=<?php 
   $EMAIL= $_SESSION['email'];
  $conn=mysqli_connect("localhost","root","","new_todo");
  $sql="SELECT `id` FROM `users` WHERE `email`='$EMAIL'";
  $result=mysqli_query($conn,$sql);
  $row= mysqli_fetch_row($result);
  mysqli_close($conn);
  echo $row[0];
 ?>" method="post">
    <div class="container">
        <?php if (isset($_SESSION['en_errors'])):?>
        <?php foreach($_SESSION['en_errors'] as $error):?>
        <div class="alert alert-danger" role="alert">
            <?php echo $error;  ?>
        </div>
        <?php endforeach; unset($_SESSION['en_errors']); endif;?>
        <div class="mb-3">
            <label for="edit_name" class="form-label">Edit Name</label>
            <input type="text" name="edit_name" class="form-control" id="edit_name" >
        </div>
    <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\footer.php');?>