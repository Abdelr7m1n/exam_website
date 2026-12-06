<?php
session_start();

$host  = "localhost";
$usern = "exam_user";
$pswd  = "Exam@2026pass";
$dbn   = "exam_db";

$con = mysqli_connect($host, $usern, $pswd) or die("Error: Connection Failure");
mysqli_select_db($con, $dbn);

$professor_code = "prof2026";
?>
