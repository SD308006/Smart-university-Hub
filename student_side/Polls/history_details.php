<?php include 'db.php';
$id = $_GET['id'];
$sid = $_SESSION['student_id'];

$data = $conn->query("
SELECT p.title, o.option_text, v.vote_time 
FROM poll_votes v
JOIN poll_options o ON v.option_id=o.option_id
JOIN polls p ON p.poll_id=v.poll_id
WHERE v.poll_id=$id AND v.student_id=$sid
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/polls.css">
</head>
<body>

<div class="header"><?= $data['title'] ?></div>

<div class="history-box">
<p><b>You voted:</b> <?= $data['option_text'] ?></p>
<p><b>Date:</b> <?= date("d M Y", strtotime($data['vote_time'])) ?></p>
<p><b>Time:</b> <?= date("h:i A", strtotime($data['vote_time'])) ?></p>
</div>

</body>
</html>
