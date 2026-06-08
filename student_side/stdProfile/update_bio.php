<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    exit("Unauthorized");
}

include($_SERVER['DOCUMENT_ROOT'] . "/Final_year/student_side/db_connect.php");

$student_id = $_SESSION['student_id'];
$bio = trim($_POST['bio']);

$sql = "UPDATE student_profile 
        SET bio = ?
        WHERE student_id = ?";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "si", $bio, $student_id);
mysqli_stmt_execute($stmt);

header("Location: stdprofile.php");
exit;
