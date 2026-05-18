<?php
session_start();

if(!isset($_SESSION['user_id'])){
    $_SESSION['redirect_after_login'] = "download.php?id=".$_GET['id'];
    header("location: login.php");
    exit();
}

include 'includes/db.php';

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM resumes WHERE id='$id'");
$resume = mysqli_fetch_assoc($q);

if(!$resume){
    die("Resume not found");
}

mysqli_query($conn, "UPDATE resumes SET user_id='".$_SESSION['user_id']."' WHERE id='$id'");

$template_file = 'templates/'.$resume['template_slug'].'.php';

ob_start();
include $template_file;
$resume_html = ob_get_clean();

$css = file_get_contents("assets/css/templates.css");
$html = "<html><head><style>".$css."</style></head><body>".$resume_html."</body></html>";

if(file_exists("vendor/autoload.php")){
    require "vendor/autoload.php";

    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper("A4", "portrait");
    $dompdf->render();
    $dompdf->stream("resume.pdf", ["Attachment" => true]);
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dompdf Required</title>
    <style>
        body{font-family:Arial;background:#f8fafc;padding:40px}
        .box{max-width:760px;margin:auto;background:#fff;padding:30px;border-radius:20px;box-shadow:0 20px 50px rgba(0,0,0,.08)}
        code{background:#111827;color:#fff;display:block;padding:15px;border-radius:12px;margin:15px 0}
        a{background:#2563eb;color:#fff;padding:12px 18px;border-radius:10px;text-decoration:none}
    </style>
</head>
<body>
    <div class="box">
        <h1>Dompdf install required for direct PDF download</h1>
        <p>Run this command inside your project folder:</p>
        <code>composer require dompdf/dompdf</code>
        <p>Then click download again. Until then, you can use browser print method.</p>
        <a href="preview.php?id=<?php echo $id; ?>">Back to Preview</a>
    </div>
</body>
</html>
