<?php 
include 'db.php';
require('../student/header.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Let's Poll</title>
    <link rel="stylesheet" href="assets/css/polls.css">
</head>
<body>

<div class="header">Let's Poll</div>

<div class="tabs">
    <a href="?tab=active" class="tab <?= ($_GET['tab'] ?? 'active')=='active'?'active':'' ?>">Active Polls</a>
    <a href="?tab=history" class="tab <?= ($_GET['tab'] ?? '')=='history'?'active':'' ?>">Your History</a>
</div>

<?php
$tab = $_GET['tab'] ?? 'active';

if($tab == 'active'){
    /* ================= ACTIVE POLLS ================= */
    $sql = "SELECT * FROM polls WHERE CURDATE() BETWEEN start_date AND end_date";
    $result = $conn->query($sql);

    while($row = $result->fetch_assoc()){
        $end = strtotime($row['end_date']);
        $now = time();
        $diff = $end - $now;
        $days = floor($diff / 86400);
        $hours = floor(($diff % 86400) / 3600);

        echo "
        <div class='poll-card'>
            <div>
                <span class='poll-title'>{$row['title']}</span>
                <span class='poll-time'>{$days}d {$hours}h left</span>
            </div>
            <br>
            <a href='poll_details.php?id={$row['poll_id']}' class='vote-btn'>Vote Now</a>
        </div>";
    }

}else{
    /* ================= POLL HISTORY ================= */
    $sid = $_SESSION['student_id'];

    $sql = "
        SELECT DISTINCT p.poll_id, p.title, p.end_date
        FROM polls p
        JOIN poll_votes v ON v.poll_id = p.poll_id
        WHERE v.student_id = $sid
        ORDER BY v.vote_time DESC
    ";

    $result = $conn->query($sql);

    echo "<table>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Your Choice</th>
            </tr>";

    while($row = $result->fetch_assoc()){
        $status = (date('Y-m-d') > $row['end_date']) ? 'Closed' : 'Active';

        $choice = $conn->query("
            SELECT o.option_text 
            FROM poll_votes v
            JOIN poll_options o ON o.option_id = v.option_id
            WHERE v.poll_id = {$row['poll_id']} 
              AND v.student_id = $sid
        ")->fetch_assoc()['option_text'];

        echo "
        <tr>
            <td>{$row['title']}</td>
            <td>$status</td>
            <td>$choice</td>
        </tr>";
    }

    echo "</table>";
}
?>

</body>
</html>
