<?php
include 'db.php';
$id = (int)$_GET['id'];
$sid = $_SESSION['student_id'];

$poll = $conn->query("SELECT * FROM polls WHERE poll_id=$id")->fetch_assoc();

$voted = $conn->query("
    SELECT option_id FROM poll_votes 
    WHERE poll_id=$id AND student_id=$sid
")->fetch_assoc();

$options = $conn->query("SELECT * FROM poll_options WHERE poll_id=$id");
$totalVotes = $conn->query("
    SELECT SUM(votes) t FROM poll_options WHERE poll_id=$id
")->fetch_assoc()['t'];
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/polls.css">
</head>
<body>

<div class="header"><?= $poll['title'] ?></div>

<div class="poll-card">

<?php if(!$voted){ ?>
<form method="POST" action="submit_vote.php">
<input type="hidden" name="poll_id" value="<?= $id ?>">

<?php while($op = $options->fetch_assoc()){ ?>
<label class="option">
<input type="radio" name="option_id" value="<?= $op['option_id'] ?>" required>
<?= $op['option_text'] ?>
</label>
<?php } ?>

<button class="vote-btn">Vote Now</button>
</form>

<?php } else { ?>

<p><b>You voted:</b>
<?= $conn->query("SELECT option_text FROM poll_options WHERE option_id={$voted['option_id']}")->fetch_assoc()['option_text']; ?>
</p>

<?php
$options->data_seek(0);
while($op = $options->fetch_assoc()){
$percent = $totalVotes ? round(($op['votes']/$totalVotes)*100) : 0;
?>
<div class="result-row">
<?= $op['option_text'] ?> (<?= $op['votes'] ?>)
<div class="progress">
<div class="progress-bar" style="width:<?= $percent ?>%"></div>
</div>
<?= $percent ?>%
</div>
<?php } ?>

<button class="back-btn" onclick="location.href='index.php'">Back</button>

<?php } ?>



</div>
</body>
</html>


<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/polls.css">
<script src="assets/js/polls.js"></script>
</head>
<body>



</body>
</html>
