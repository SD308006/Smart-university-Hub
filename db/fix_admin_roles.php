<?php
// Direct fix for admin roles
$con = mysqli_connect('localhost', 'root', '', 'university_hub');

if (!$con) {
    die("Connection failed");
}

echo "<h2>Fixing roles...</h2>";

// 1. Change role to VARCHAR
mysqli_query($con, "ALTER TABLE admin_log MODIFY role VARCHAR(50) DEFAULT 'job_manager'");
echo "1. Changed role column to VARCHAR<br>";

// 2. Fix empty roles
mysqli_query($con, "UPDATE admin_log SET role = 'job_manager' WHERE role IS NULL OR role = '' OR TRIM(role) = ''");
echo "2. Fixed empty roles: " . mysqli_affected_rows($con) . " rows<br>";

// 3. Fix old role names
mysqli_query($con, "UPDATE admin_log SET role = 'job_manager' WHERE role = 'employee_admin'");
echo "3. Converted employee_admin: " . mysqli_affected_rows($con) . " rows<br>";

mysqli_query($con, "UPDATE admin_log SET role = 'schedule_manager' WHERE role = 'university_staff'");
echo "4. Converted university_staff: " . mysqli_affected_rows($con) . " rows<br>";

// 4. Show current state
echo "<h3>Current admins:</h3><table border='1' cellpadding='5'><tr><th>Username</th><th>Role</th></tr>";
$result = mysqli_query($con, "SELECT admin_name, role FROM admin_log");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td>{$row['admin_name']}</td><td><strong>{$row['role']}</strong></td></tr>";
}
echo "</table>";

echo "<h2 style='color: green;'>✓ Done! Now go to Admin Management and press Ctrl+F5</h2>";
echo "<a href='../UHab/admin/admin_management/index.php'>Go to Admin Management</a>";

mysqli_close($con);
?>


