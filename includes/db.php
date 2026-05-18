<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "resume_builder_free";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>
