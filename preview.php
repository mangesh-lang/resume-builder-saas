<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
$id = $_REQUEST['id'];
$q = mysqli_query($conn, "SELECT * FROM resumes WHERE id='$id'");
$resume = mysqli_fetch_assoc($q);

if(!$resume){
    echo "<div class='container section'><h2>Resume not found</h2></div>";
    include 'includes/footer.php';
    exit();
}

if(empty($resume['share_token'])){
    $token = bin2hex(random_bytes(16));
    mysqli_query($conn, "UPDATE resumes SET share_token='$token' WHERE id='$id'");
    $resume['share_token'] = $token;
}

$share_link = "share.php?token=".$resume['share_token'];
?>

<section class="preview-page">
    <div class="container">
        <div class="preview-actions">
            <div>
                <h1>Resume Preview</h1>
                <p>Check your resume before download.</p>
            </div>
            <div>
                <a href="<?php echo $share_link; ?>" class="btn-light" target="_blank">Share Link</a>
                <a href="builder.php?template=<?php echo $resume['template_slug']; ?>" class="btn-light">Create New</a>
                <a href="download.php?id=<?php echo $resume['id']; ?>" class="btn-primary">Download PDF</a>
            </div>
        </div>

        <div class="share-box">
            <b>Public Share Link:</b>
            <input type="text" value="<?php echo $share_link; ?>" readonly onclick="this.select()">
        </div>

        <div class="resume-preview-wrap">
            <?php include 'templates/'.$resume['template_slug'].'.php'; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
