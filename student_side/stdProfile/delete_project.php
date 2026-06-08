<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . "/Final_year/student_side/db_connect.php");

if (!isset($_SESSION['student_id'])) {
    exit("Unauthorized");
}

$student_id = $_SESSION['student_id'];
$project_id = intval($_GET['id']);

/* Make sure project belongs to this student */
$check = mysqli_query($con,
    "SELECT * FROM student_projects 
     WHERE id = $project_id AND student_id = $student_id");

if (mysqli_num_rows($check) == 1) {

    $project = mysqli_fetch_assoc($check);

    // delete thumbnail
    if ($project['thumbnail']) {
        @unlink("uploads/thumbnails/" . $project['thumbnail']);
    }

    // OPTIONAL: delete project folder later if needed

    mysqli_query($con,
        "DELETE FROM student_projects WHERE id = $project_id");
}

header("Location: stdprofile.php");
exit;
