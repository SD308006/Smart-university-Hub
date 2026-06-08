<?php
session_start();
require '../../UHab/admin/inc/essentials.php';

// Check if admin is logged in and has appropriate role
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true || (!isSuperAdmin() && !isPollManager())) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

// Display errors for debugging (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "university_hub";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture POST data
$title = $_POST['title'];
$description = $_POST['description'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];
$options = $_POST['options']; // This is an array

// Insert poll
$stmt = $conn->prepare("INSERT INTO polls (title, description, start_date, end_date) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $title, $description, $start_date, $end_date);

if ($stmt->execute()) {
    $poll_id = $stmt->insert_id;

    // Insert options
    $stmt->close();

    $stmt_opt = $conn->prepare("INSERT INTO poll_options (poll_id, option_text) VALUES (?, ?)");
    foreach ($options as $opt_text) {
        $opt_text = trim($opt_text);
        if ($opt_text !== '') {
            $stmt_opt->bind_param("is", $poll_id, $opt_text);
            $stmt_opt->execute();
        }
    }
    $stmt_opt->close();

    // ✅ Return plain success message
    echo "success";

} else {
    echo "error: " . $stmt->error;
}

$conn->close();
?>
