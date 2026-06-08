<?php
include($_SERVER['DOCUMENT_ROOT'] . "/Final_year/student_side/db_connect.php");

$id = intval($_GET['id']);

$p = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT * FROM student_projects WHERE id = $id")
);

if (!$p) {
    die("Project not found");
}
?>

<!DOCTYPE html>
<html>
<head>


    <!-- CSS -->
    <link rel="stylesheet" href="stdpr.css">
    <!--<link rel="stylesheet" href="stdpr-images.css">-->

    <!-- Icons -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <title><?= htmlspecialchars($p['title']) ?></title>
    <style>
        .project-view-box {
            max-width: 700px;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            padding: 20px;
        }

        .project-view-box img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .project-file {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .download-btn {
            padding: 6px 14px;
            background: #000;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="project-view-box">
    <!-- BACK BUTTON -->
        <a href="../stdProfile/stdprofile.php" class="stdpr-back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
    <img src="uploads/thumbnails/<?= htmlspecialchars($p['thumbnail']) ?>">

    <h2><?= htmlspecialchars($p['title']) ?></h2>
    <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>

    <div class="project-file">
        <span><?= htmlspecialchars($p['project_file']) ?></span>

        <a href="download_project.php?id=<?= $p['id'] ?>"
           class="download-btn">
            ⬇ Download
        </a>
    </div>
</div>

</body>
</html>
