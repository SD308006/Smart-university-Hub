<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$con = mysqli_connect("localhost", "root", "", "university_hub");
if (!$con) {
    die("DB failed");
}

$student_id = $_SESSION['student_id'];

if (!isset($_FILES['cover_image'])) {
    header("Location: stdprofile.php");
    exit;
}

$file = $_FILES['cover_image'];

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$allowed = ['jpg','jpeg','png','webp'];

if (!in_array(strtolower($ext), $allowed)) {
    header("Location: stdprofile.php");
    exit;
}

$filename = "cover_" . $student_id . "." . $ext;
$target = "uploads/cover/" . $filename;

/* MOVE FILE */
move_uploaded_file($file['tmp_name'], $target);

/* UPDATE DATABASE */
mysqli_query(
    $con,
    "UPDATE student_profile 
     SET cover_image='$filename' 
     WHERE student_id='$student_id'"
);

header("Location: stdprofile.php");
exit;
