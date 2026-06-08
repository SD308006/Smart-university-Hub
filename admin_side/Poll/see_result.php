-<?php
session_start();
require '../../UHab/admin/inc/essentials.php';
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true || (!isSuperAdmin() && !isPollManager())) {
    header('Location: ../../UHab/admin/dashboard.php');
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "university_hub";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$poll_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($poll_id <= 0) {
    die("Invalid poll ID.");
}

// Fetch poll details
$pollStmt = $conn->prepare("SELECT * FROM polls WHERE poll_id = ?");
$pollStmt->bind_param("i", $poll_id);
$pollStmt->execute();
$pollResult = $pollStmt->get_result();

if ($pollResult->num_rows === 0) {
    die("Poll not found.");
}

$poll = $pollResult->fetch_assoc();

// Fetch poll options and votes
$optionsStmt = $conn->prepare("SELECT option_text, votes FROM poll_options WHERE poll_id = ?");
$optionsStmt->bind_param("i", $poll_id);
$optionsStmt->execute();
$optionsResult = $optionsStmt->get_result();

$options = [];
$totalVotes = 0;
while ($row = $optionsResult->fetch_assoc()) {
    $options[] = $row;
    $totalVotes += $row['votes'];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Poll Result - <?= htmlspecialchars($poll['title']) ?></title>
    <link rel="stylesheet" href="poll.css">
</head>
<body>

<div class="container">

    <h1 class="poll-title"><?= htmlspecialchars($poll['title']) ?></h1>

    <p class="poll-description"><?= nl2br(htmlspecialchars($poll['description'])) ?></p>

    <p class="poll-dates">
        <small>Start Date: <?= htmlspecialchars($poll['start_date']) ?></small><br />
        <small>End Date: <?= htmlspecialchars($poll['end_date']) ?></small>
    </p>

    <div class="options-container">
        <?php foreach ($options as $opt): 
            $voteCount = intval($opt['votes']);
            $percent = ($totalVotes > 0) ? round(($voteCount / $totalVotes) * 100, 1) : 0;
        ?>
            <button class="option-btn" data-percent="<?= $percent ?>">
                <div class="option-text"><?= htmlspecialchars($opt['option_text']) ?></div>
                <div class="votes-count"><?= $voteCount ?></div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?= $percent ?>%;"></div>
                </div>
                <span class="tooltip"><?= $percent ?>%</span>
            </button>
        <?php endforeach; ?>
    </div>

    <button class="back-btn" onclick="history.back()">← Back</button>

</div>

<script src="see_result.js"></script>
</body>
</html>
