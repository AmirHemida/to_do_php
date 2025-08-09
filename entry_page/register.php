<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\main_header.php');session_start(); ?>

    <nav>
        <a href="login.php">login</a>
    </nav>
    <!-- Registration Form -->
    <div class="container"> 
        <?php if (isset($_SESSION['r_errors'])):?>
        <?php foreach($_SESSION['r_errors'] as $error):?>
        <div class="alert alert-danger" role="alert">
            <?php echo $error;  ?>
        </div>
        <?php endforeach; unset($_SESSION['r_errors']); endif;?>
        <h2>Create an Account</h2>
        <form id="registration-form" action="handelers/handel_register.php" method="post">
            <label for="name">Username</label>
            <input type="text" id="name" name="name" required placeholder="Enter your username">
            
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required placeholder="Enter your email">
    
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required placeholder="Create a password">
            
            <label for="confirmpassword">Confirm Password</label>
            <input type="password" id="confirmpassword" name="confirmpassword" required placeholder="Confirm your password">
            <p class="error" id="password-error"></p>
            
            <button type="submit">Register</button>
        </form>
        <div class="form-footer">
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\footer.php');?>