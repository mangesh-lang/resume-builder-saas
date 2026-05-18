<?php
session_start();
include 'includes/db.php';

$error = "";

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($q) > 0){
        $user = mysqli_fetch_assoc($q);
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            if(isset($_SESSION['redirect_after_login'])){
                $redirect = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                header("location: ".$redirect);
                exit();
            }

            header("location: index.php");
            exit();
        }else{
            $error = "Invalid password";
        }
    }else{
        $error = "Email not found";
    }
}
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<section class="auth-page">
    <form method="POST" class="auth-box">
        <h1>Login</h1>
        <p>Login to download your resume.</p>
        <?php if($error){ echo "<div class='alert'>$error</div>"; } ?>
        <input type="email" name="email" placeholder="Email address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login" class="btn-primary">Login</button>
        <p>New user? <a href="register.php">Create account</a></p>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
