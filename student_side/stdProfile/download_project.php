<?php
include($_SERVER['DOCUMENT_ROOT'] . "/Final_year/student_side/db_connect.php");

$id = intval($_GET['id']);

$p = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT * FROM student_projects WHERE id = $id")
);

if (!$p) {
    exit("File not found");
}

$filePath = "uploads/projects/" . $p['project_file'];

if (!file_exists($filePath)) {
    exit("File missing");
}

header("Content-Type: application/zip");
header("Content-Disposition: attachment; filename=" . basename($filePath));
header("Content-Length: " . filesize($filePath));

readfile($filePath);
exit;
