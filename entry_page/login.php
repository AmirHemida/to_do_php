<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\main_header.php');session_start();?>
    <nav>
        <a href="register.php">sign up</a>
    </nav>
<div class="container">
        <?php if (isset($_SESSION['l_errors'])):?>
        <?php foreach($_SESSION['l_errors'] as $error):?>
        <div class="alert alert-danger" role="alert">
            <?php echo $error;  ?>
        </div>
        <?php endforeach; unset($_SESSION['l_errors']); endif;?>
        <h2>Login to Your Account</h2>
        <form action="handelers/handel_login.php" method="POST">
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Sign Up</a></p>
    </div>
<?php include('H:\XAMPP2\htdocs\DVD\new_todo\entry_page\htmlcodes\footer.php');?>