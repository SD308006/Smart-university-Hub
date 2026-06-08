<?php
/**
 * Database Migration: Update admin_log role enum to include all manager types
 * Run this script once to update the database schema
 */

$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'university_hub';

$con = mysqli_connect($hname, $uname, $pass, $db);

if (!$con) {
    die("Cannot Connect to Database: " . mysqli_connect_error() . "\n");
}

echo "Connected to database successfully!\n\n";

// Update the role enum to include all manager types
$query = "ALTER TABLE admin_log 
          MODIFY COLUMN role ENUM('superadmin', 'job_manager', 'schedule_manager', 'event_manager', 'content_manager', 'student_affairs') 
          DEFAULT 'job_manager'";

if (mysqli_query($con, $query)) {
    echo "✓ Successfully updated admin_log role enum to include all manager types\n";
    echo "  - superadmin\n";
    echo "  - job_manager\n";
    echo "  - schedule_manager\n";
    echo "  - event_manager\n";
    echo "  - content_manager\n";
    echo "  - student_affairs\n";
} else {
    echo "✗ Error updating admin_log: " . mysqli_error($con) . "\n";
}

// Verify the change
$query = "SHOW COLUMNS FROM admin_log LIKE 'role'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
echo "\nCurrent role column definition:\n";
echo "Type: " . $row['Type'] . "\n";
echo "Default: " . $row['Default'] . "\n";

// Update old role values if any exist
echo "\nUpdating old role values...\n";

$updates = [
    "'employee_admin'" => "'job_manager'",
    "'university_staff'" => "'schedule_manager'"
];

foreach ($updates as $old => $new) {
    $query = "UPDATE admin_log SET role = $new WHERE role = $old";
    if (mysqli_query($con, $query)) {
        $affected = mysqli_affected_rows($con);
        if ($affected > 0) {
            echo "✓ Updated $affected record(s) from $old to $new\n";
        }
    }
}

echo "\n✓ Database migration completed successfully!\n";
echo "\nYou can now use these roles in your Admin Management module:\n";
echo "  → Job Manager: Manages job postings and applications\n";
echo "  → Schedule Manager: Manages class schedules\n";
echo "  → Event Manager: Manages university events\n";
echo "  → Content Manager: Manages website content\n";
echo "  → Student Affairs: Manages student-related matters\n";

mysqli_close($con);
?>
