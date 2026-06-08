<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . "/Final_year/student_side/db_connect.php");

if (!isset($_SESSION['student_id'])) {
    exit("Unauthorized");
}

$student_id = $_SESSION['student_id'];
$title = $_POST['title'];
$description = $_POST['description'];

// upload folders (relative to THIS file)
$thumb_dir = "uploads/thumbnails/";
$project_dir = "uploads/projects/";

if (!is_dir($thumb_dir)) mkdir($thumb_dir, 0777, true);
if (!is_dir($project_dir)) mkdir($project_dir, 0777, true);

// thumbnail
$thumb_name = time() . "_" . $_FILES['thumbnail']['name'];
move_uploaded_file(
    $_FILES['thumbnail']['tmp_name'],
    $thumb_dir . $thumb_name
);

// project zip
$project_name = time() . "_" . $_FILES['project_file']['name'];
move_uploaded_file(
    $_FILES['project_file']['tmp_name'],
    $project_dir . $project_name
);

// insert DB
$sql = "INSERT INTO student_projects 
        (student_id, title, description, thumbnail, project_file)
        VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "issss",
    $student_id,
    $title,
    $description,
    $thumb_name,
    $project_name
);
mysqli_stmt_execute($stmt);

header("Location: stdprofile.php");
exit;
