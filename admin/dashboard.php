<?php include 'admin-header.php'; ?>

<?php
$user_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));
$resume_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM resumes"));
$template_count = 28;
?>

<div class="top">
    <div>
        <h1>Admin Dashboard</h1>
        <p>Manage users, resumes, templates and analytics.</p>
    </div>
</div>

<div class="cards">
    <div class="card">
        <h3><?php echo $user_count; ?></h3>
        <p>Total Users</p>
    </div>

    <div class="card">
        <h3><?php echo $resume_count; ?></h3>
        <p>Total Resumes</p>
    </div>

    <div class="card">
        <h3><?php echo $template_count; ?></h3>
        <p>Total Templates</p>
    </div>
</div>

<?php include 'admin-footer.php'; ?>
