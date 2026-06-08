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

if (!isset($_FILES['profile_image'])) {
    header("Location: stdprofile.php");
    exit;
}

$file = $_FILES['profile_image'];

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$allowed = ['jpg','jpeg','png','webp'];

if (!in_array(strtolower($ext), $allowed)) {
    header("Location: stdprofile.php");
    exit;
}

$filename = "profile_" . $student_id . "." . $ext;
$target = "uploads/profile/" . $filename;

/* MOVE FILE */
move_uploaded_file($file['tmp_name'], $target);

/* UPDATE DATABASE */
mysqli_query(
    $con,
    "UPDATE student_profile 
     SET profile_image='$filename' 
     WHERE student_id='$student_id'"
);

header("Location: stdprofile.php");
exit;
