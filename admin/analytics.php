<?php include 'admin-header.php'; ?>

<?php
$total_users = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));
$total_resumes = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM resumes"));
$total_download_ready = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM resumes WHERE user_id IS NOT NULL"));

$popular = mysqli_query($conn, "SELECT template_slug, COUNT(*) as total FROM resumes GROUP BY template_slug ORDER BY total DESC LIMIT 10");
$latest = mysqli_query($conn, "SELECT * FROM resumes ORDER BY id DESC LIMIT 8");
?>

<div class="top">
    <div>
        <h1>Admin Analytics</h1>
        <p>Track users, resumes and popular templates.</p>
    </div>
</div>

<div class="cards">
    <div class="card">
        <h3><?php echo $total_users; ?></h3>
        <p>Total Users</p>
    </div>
    <div class="card">
        <h3><?php echo $total_resumes; ?></h3>
        <p>Total Resumes Created</p>
    </div>
    <div class="card">
        <h3><?php echo $total_download_ready; ?></h3>
        <p>Logged-in Downloads</p>
    </div>
</div>

<br><br>

<h2>Popular Templates</h2>
<br>
<table>
    <tr>
        <th>Template</th>
        <th>Total Used</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($popular)){ ?>
    <tr>
        <td><?php echo $row['template_slug']; ?></td>
        <td><?php echo $row['total']; ?></td>
    </tr>
    <?php } ?>
</table>

<br><br>

<h2>Latest Resumes</h2>
<br>
<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Template</th>
        <th>Created</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($latest)){ ?>
    <tr>
        <td><?php echo $row['full_name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['template_slug']; ?></td>
        <td><?php echo $row['created_at']; ?></td>
    </tr>
    <?php } ?>
</table>

<?php include 'admin-footer.php'; ?>
