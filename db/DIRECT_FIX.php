<?php
/**
 * DIRECT DATABASE FIX - No questions, just fixes everything
 */

$con = mysqli_connect('localhost', 'root', '', 'university_hub');

if (!$con) {
    die("Cannot connect");
}

echo "<h1>Fixing NOW...</h1>";

// 1. First, let's see what we have
echo "<h2>BEFORE:</h2><pre>";
$result = mysqli_query($con, "SELECT admin_name, role, CHAR_LENGTH(role) as len FROM admin_log");
while ($row = mysqli_fetch_assoc($result)) {
    echo "User: {$row['admin_name']} | Role: [{$row['role']}] | Length: {$row['len']}\n";
}
echo "</pre>";

// 2. Fix the ENUM - FORCE it
mysqli_query($con, "ALTER TABLE admin_log MODIFY role VARCHAR(50) DEFAULT 'job_manager'");
echo "<p>✓ Changed role to VARCHAR</p>";

// 3. Update ALL rows with proper values
mysqli_query($con, "UPDATE admin_log SET role = 'job_manager' WHERE role = 'employee_admin' OR role = '' OR role IS NULL OR TRIM(role) = ''");
$affected = mysqli_affected_rows($con);
echo "<p>✓ Fixed $affected rows with empty/old roles</p>";

mysqli_query($con, "UPDATE admin_log SET role = 'schedule_manager' WHERE role = 'university_staff'");
$affected = mysqli_affected_rows($con);
echo "<p>✓ Fixed $affected rows with old schedule role</p>";

// 4. Make sure superadmin is correct
mysqli_query($con, "UPDATE admin_log SET role = 'superadmin' WHERE admin_name = 'superadmin'");
echo "<p>✓ Fixed superadmin</p>";

// 5. Show what we have now
echo "<h2>AFTER:</h2><pre>";
$result = mysqli_query($con, "SELECT admin_name, role FROM admin_log");
while ($row = mysqli_fetch_assoc($result)) {
    echo "User: {$row['admin_name']} | Role: {$row['role']}\n";
}
echo "</pre>";

echo "<h2 style='color: green;'>✅ DONE! Now refresh Admin Management page (Ctrl+F5)</h2>";
echo "<p><a href='../UHab/admin/admin_management/index.php'>→ Go to Admin Management</a></p>";

mysqli_close($con);
?>




