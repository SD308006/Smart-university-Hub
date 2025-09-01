<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    http_response_code(403);
    echo '<div class="no-results">Access denied. Please login as admin.</div>';
    exit;
}

require_once '../../db/db.php';

if (!isset($_POST['room']) || empty(trim($_POST['room']))) {
    echo '<div class="no-results">Please enter a room number to search.</div>';
    exit;
}

$room = trim($_POST['room']);

try {
    // Search for schedules by room number (case-insensitive partial match)
    $stmt = $pdo->prepare("
        SELECT * FROM class_schedule
        WHERE room LIKE ?
        ORDER BY schedule_date ASC, start_time ASC
    ");
    $stmt->execute(['%' . $room . '%']);
    $schedules = $stmt->fetchAll();

    if (empty($schedules)) {
        echo '<div class="no-results">No schedules found for room: <strong>' . htmlspecialchars($room) . '</strong></div>';
    } else {
        echo '<div style="margin-bottom: 20px; text-align: center; color: #0bc5ea; font-weight: 600;">';
        echo 'Found ' . count($schedules) . ' schedule(s) for room: <strong>' . htmlspecialchars($room) . '</strong>';
        echo '</div>';

        foreach ($schedules as $schedule) {
            $statusClass = '';
            $statusText = '';

            $scheduleDate = strtotime($schedule['schedule_date']);
            $today = strtotime('today');

            if ($scheduleDate < $today) {
                $statusClass = 'expired';
                $statusText = 'Expired';
            } elseif ($scheduleDate == $today) {
                $statusClass = 'today';
                $statusText = 'Today';
            } else {
                $statusClass = 'upcoming';
                $statusText = 'Upcoming';
            }

            echo '<div class="schedule-card">';
            echo '<div class="schedule-header">';
            echo '<h3 class="schedule-title">' . htmlspecialchars($schedule['course_name']) . '</h3>';
            echo '<span class="schedule-room">' . htmlspecialchars($schedule['room']) . '</span>';
            echo '</div>';

            echo '<div class="schedule-details">';
            echo '<div class="detail-item">';
            echo '<div class="detail-label">Department</div>';
            echo '<div class="detail-value">' . htmlspecialchars($schedule['department']) . '</div>';
            echo '</div>';

            echo '<div class="detail-item">';
            echo '<div class="detail-label">Date</div>';
            echo '<div class="detail-value">' . date('M d, Y', strtotime($schedule['schedule_date'])) . '</div>';
            echo '</div>';

            echo '<div class="detail-item">';
            echo '<div class="detail-label">Time</div>';
            echo '<div class="detail-value">' . date('g:i A', strtotime($schedule['start_time'])) . ' - ' . date('g:i A', strtotime($schedule['end_time'])) . '</div>';
            echo '</div>';

            echo '<div class="detail-item">';
            echo '<div class="detail-label">Teacher</div>';
            echo '<div class="detail-value">' . htmlspecialchars($schedule['teacher_name']) . '</div>';
            echo '</div>';

            echo '<div class="detail-item">';
            echo '<div class="detail-label">Status</div>';
            echo '<div class="detail-value"><span class="status-' . $statusClass . '">' . $statusText . '</span></div>';
            echo '</div>';
            echo '</div>';

            echo '</div>';
        }
    }

} catch(PDOException $e) {
    echo '<div class="no-results">Error searching schedules: ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>