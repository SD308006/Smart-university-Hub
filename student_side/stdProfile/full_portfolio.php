<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . "/Final_year/student_side/db_connect.php");

$student_id = $_SESSION['student_id'];
?>

<h2>My Full Portfolio</h2>

<div class="stdpr-projects">
<?php
$result = mysqli_query($con,
    "SELECT * FROM student_projects 
     WHERE student_id = $student_id 
     ORDER BY created_at DESC");

while ($p = mysqli_fetch_assoc($result)) {
?>
    <div class="stdpr-project-card">
        <img src="uploads/thumbnails/<?= htmlspecialchars($p['thumbnail']) ?>">

        <h4><?= htmlspecialchars($p['title']) ?></h4>
        <p><?= htmlspecialchars($p['description']) ?></p>

        <a href="view_project.php?id=<?= $p['id'] ?>" class="stdpr-btn">
            View Files
        </a>

        <a href="download_project.php?id=<?= $p['id'] ?>" class="stdpr-btn-outline">
            Download ZIP
        </a>
    </div>
<?php } ?>
</div>
