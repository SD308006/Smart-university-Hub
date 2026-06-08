<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    exit("Unauthorized");
}

include($_SERVER['DOCUMENT_ROOT'] . "/Final_year/student_side/db_connect.php");

$student_id = $_SESSION['student_id'];
$department = trim($_POST['department']);
$semester   = trim($_POST['semester']);

/* update */
$sql = "UPDATE student_profile 
        SET department = ?, semester = ?
        WHERE student_id = ?";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "ssi", $department, $semester, $student_id);
mysqli_stmt_execute($stmt);

header("Location: stdprofile.php");
exit;
