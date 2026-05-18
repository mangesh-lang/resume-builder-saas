<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
$token = mysqli_real_escape_string($conn, $_GET['token'] ?? '');
$q = mysqli_query($conn, "SELECT * FROM resumes WHERE share_token='$token'");
$resume = mysqli_fetch_assoc($q);

if(!$resume){
    echo "<div class='container section'><h2>Shared resume not found</h2></div>";
    include 'includes/footer.php';
    exit();
}
?>

<section class="preview-page">
    <div class="container">
        <div class="preview-actions">
            <div>
                <h1><?php echo htmlspecialchars($resume['full_name']); ?>'s Resume</h1>
                <p>Public resume share page.</p>
            </div>
            <a href="download.php?id=<?php echo $resume['id']; ?>" class="btn-primary">Download PDF</a>
        </div>

        <div class="resume-preview-wrap">
            <?php include 'templates/'.$resume['template_slug'].'.php'; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
