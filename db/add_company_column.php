<?php
// Add company_name column to admin_log table

$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'university_hub';

$con = mysqli_connect($hname, $uname, $pass, $db);

if (!$con) {
    die("Cannot Connect to Database: " . mysqli_connect_error());
}

echo "<h2>Admin Log Table Update</h2>";
echo "<p>Adding company_name column for job managers...</p>";

// Check if column exists
$check_query = "SHOW COLUMNS FROM admin_log LIKE 'company_name'";
$result = mysqli_query($con, $check_query);

if (mysqli_num_rows($result) > 0) {
    echo "<p style='color: orange;'>⚠ Column 'company_name' already exists in admin_log table.</p>";
} else {
    // Add the column
    $alter_query = "ALTER TABLE admin_log ADD COLUMN company_name VARCHAR(255) DEFAULT NULL AFTER role";
    
    if (mysqli_query($con, $alter_query)) {
        echo "<p style='color: green;'>✓ Successfully added 'company_name' column to admin_log table.</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding column: " . mysqli_error($con) . "</p>";
    }
}

mysqli_close($con);
echo "<p>Database update complete.</p>";
echo "<p><a href='../UHab/admin/admin_management/index.php' style='color: #06b6d4; font-weight: bold;'>← Back to Admin Management</a></p>";
?>


