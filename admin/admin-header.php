<?php
include 'auth-check.php';
include '../includes/db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - ResuMate AI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:Arial,sans-serif;background:#f8fafc}
        .layout{display:flex;min-height:100vh}
        aside{width:260px;background:#111827;color:#fff;padding:25px;position:fixed;height:100vh}
        aside h2{margin-bottom:8px}
        aside h2 span{color:#2563eb}
        aside p{color:#cbd5e1;margin-bottom:20px;font-size:14px}
        aside a{display:block;padding:12px 15px;background:#1f2937;color:#fff;text-decoration:none;margin-bottom:12px;border-radius:12px;font-weight:700}
        aside a:hover{background:#2563eb}
        .logout-link{background:#dc2626!important}
        main{margin-left:260px;width:calc(100% - 260px);padding:30px}
        .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px}
        .cards{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
        .card{background:#fff;padding:25px;border-radius:20px;box-shadow:0 15px 35px rgba(16,24,40,.08)}
        .card h3{font-size:42px;color:#2563eb;margin-bottom:8px}
        table{width:100%;background:#fff;border-radius:20px;overflow:hidden;border-collapse:collapse}
        th,td{padding:15px;border-bottom:1px solid #eee;text-align:left}
        th{background:#111827;color:#fff}
        .btn{display:inline-block;padding:8px 14px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:700}
        .delete{background:#dc2626;color:#fff}
        @media(max-width:900px){
            .cards{grid-template-columns:1fr}
            aside{position:relative;width:100%;height:auto}
            main{margin-left:0;width:100%}
            .layout{flex-direction:column}
        }
    </style>
</head>
<body>
<div class="layout">
<aside>
    <h2>ResuMate<span>Admin</span></h2>
    <p>Welcome, <?php echo $_SESSION['admin_username']; ?></p>

    <a href="dashboard.php">Dashboard</a>
    <a href="users.php">Users</a>
    <a href="resumes.php">Resumes</a>
    <a href="templates.php">Templates</a>
    <a href="analytics.php">Analytics</a>
    <a href="../index.php">View Website</a>
    <a href="logout.php" class="logout-link">Logout</a>
</aside>

<main>
