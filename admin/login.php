<?php
session_start();
include '../includes/db.php';

$error = "";

if(isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $q = mysqli_query($conn, "SELECT * FROM admin_users WHERE username='$username' LIMIT 1");

    if(mysqli_num_rows($q) > 0) {
        $admin = mysqli_fetch_assoc($q);

        // Supports plain password admin123 and hashed password both
        if($password == $admin['password'] || password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Login - ResuMate AI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:Arial,sans-serif;
            background:linear-gradient(135deg,#111827,#1e3a8a);
        }
        .login-box{
            width:420px;
            max-width:92%;
            background:#fff;
            padding:35px;
            border-radius:24px;
            box-shadow:0 25px 60px rgba(0,0,0,.35);
        }
        h1{font-size:34px;margin-bottom:8px}
        h1 span{color:#2563eb}
        p{color:#667085;margin-bottom:22px}
        input{
            width:100%;
            padding:14px;
            border:1px solid #d0d5dd;
            border-radius:12px;
            margin-bottom:14px;
            outline:none;
        }
        input:focus{border-color:#2563eb}
        button{
            width:100%;
            padding:14px;
            border:none;
            border-radius:12px;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:#fff;
            font-weight:800;
            cursor:pointer;
        }
        .error{
            background:#fee2e2;
            color:#991b1b;
            padding:12px;
            border-radius:10px;
            margin-bottom:15px;
        }
        a{
            display:block;
            margin-top:18px;
            color:#2563eb;
            text-align:center;
            text-decoration:none;
            font-weight:700;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h1>ResuMate<span>Admin</span></h1>
    <p>Login required to access admin panel.</p>

    <?php if($error != "") { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Admin username" required>
        <input type="password" name="password" placeholder="Admin password" required>
        <button name="login">Login</button>
    </form>

    <a href="../index.php">← Back to Website</a>
</div>

</body>
</html>
