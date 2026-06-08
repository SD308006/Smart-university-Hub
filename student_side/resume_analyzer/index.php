<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
    exit;
}
?>
<?php require('../student/header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Analyzer - UniVerse</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../student/style.css">
    <link rel="stylesheet" href="../css/command.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        main {
            width: 100%;
            height: calc(100vh - 60px);
            position: relative;
        }

        .nav-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 30px;
            display: flex;
            align-items: center;
            height: 60px;
            box-sizing: border-box;
        }

        /* Ensure UniVerse text is visible */
        .navbar-brand {
            color: #0047ab !important;
        }

        .uv-navbar .navbar-brand {
            color: #0047ab !important;
        }

        .back-button {
            background-color: white;
            color: #667eea;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .back-button:hover {
            background-color: #f8f9fa;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .resume-container {
            width: 100%;
            height: 100%;
            background: var(--white, #fff);
        }

        .resume-iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .page-title {
            display: none;
        }
    </style>
</head>
<body>
    <div class="nav-bar">
        <a href="../student/access.php" class="back-button">← Back to Dashboard</a>
    </div>
    <main>
        <h1 class="page-title">Resume Analyzer</h1>
        <div class="resume-container">
            <iframe src="http://127.0.0.1:5001/analyzer" class="resume-iframe" title="Resume Analyzer"></iframe>
        </div>
    </main>
</body>
</html>