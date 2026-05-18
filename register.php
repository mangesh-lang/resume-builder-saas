<?php
session_start();
include 'includes/db.php';

$error = "";

if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $error = "Email already registered";
    }else{
        mysqli_query($conn, "INSERT INTO users(name,email,password) VALUES('$name','$email','$password')");
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['user_name'] = $name;

        if(isset($_SESSION['redirect_after_login'])){
            $redirect = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            header("location: ".$redirect);
            exit();
        }

        header("location: index.php");
        exit();
    }
}
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<section class="auth-page">
    <form method="POST" class="auth-box">
        <h1>Register</h1>
        <p>Create account to download your resume.</p>
        <?php if($error){ echo "<div class='alert'>$error</div>"; } ?>
        <input type="text" name="name" placeholder="Full name" required>
        <input type="email" name="email" placeholder="Email address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="register" class="btn-primary">Register</button>
        <p>Already have account? <a href="login.php">Login</a></p>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
