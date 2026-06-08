<?php
/**
 * COMPLETE FIX FOR ADMIN ROLES
 * Run this ONCE to fix everything
 */

$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'university_hub';

$con = mysqli_connect($hname, $uname, $pass, $db);

if (!$con) {
    die("ERROR: Cannot connect to database: " . mysqli_connect_error());
}

echo "<!DOCTYPE html><html><head><style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f7fa; }
.success { color: #10b981; font-weight: bold; font-size: 18px; }
.error { color: #ef4444; font-weight: bold; }
.box { background: white; padding: 20px; margin: 10px 0; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
</style></head><body>";

echo "<h1>🔧 Fixing Admin Roles...</h1>";

// STEP 1: Fix the ENUM to include all new roles
echo "<div class='box'><h2>Step 1: Updating Database Structure</h2>";

$query = "ALTER TABLE admin_log MODIFY COLUMN role ENUM(
    'superadmin',
    'job_manager',
    'schedule_manager', 
    'event_manager',
    'content_manager',
    'student_affairs',
    'employee_admin',
    'university_staff'
) DEFAULT 'job_manager'";

if (mysqli_query($con, $query)) {
    echo "<p class='success'>✓ Database structure updated</p>";
} else {
    echo "<p class='error'>✗ Error: " . mysqli_error($con) . "</p>";
}
echo "</div>";

// STEP 2: Convert old role values to new ones
echo "<div class='box'><h2>Step 2: Converting Old Roles</h2>";

$conversions = [
    "UPDATE admin_log SET role = 'job_manager' WHERE role = 'employee_admin'",
    "UPDATE admin_log SET role = 'schedule_manager' WHERE role = 'university_staff'"
];

foreach ($conversions as $query) {
    if (mysqli_query($con, $query)) {
        $affected = mysqli_affected_rows($con);
        if ($affected > 0) {
            echo "<p class='success'>✓ Converted $affected role(s)</p>";
        }
    }
}
echo "</div>";

// STEP 3: Fix NULL or empty roles
echo "<div class='box'><h2>Step 3: Fixing Empty Roles</h2>";

$query = "UPDATE admin_log SET role = 'job_manager' WHERE role IS NULL OR role = '' OR role NOT IN (
    'superadmin', 'job_manager', 'schedule_manager', 'event_manager', 'content_manager', 'student_affairs'
)";

if (mysqli_query($con, $query)) {
    $affected = mysqli_affected_rows($con);
    if ($affected > 0) {
        echo "<p class='success'>✓ Fixed $affected empty/invalid role(s)</p>";
    } else {
        echo "<p class='success'>✓ No empty roles found</p>";
    }
} else {
    echo "<p class='error'>✗ Error: " . mysqli_error($con) . "</p>";
}
echo "</div>";

// STEP 4: Show current status
echo "<div class='box'><h2>Step 4: Current Admin List</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f3f4f6;'><th>#</th><th>Username</th><th>Role</th><th>Status</th></tr>";

$query = "SELECT sr_no, admin_name, role FROM admin_log ORDER BY sr_no";
$result = mysqli_query($con, $query);
$i = 1;

while ($row = mysqli_fetch_assoc($result)) {
    $status = "✓ OK";
    $color = "#10b981";
    
    if (empty($row['role']) || $row['role'] == '') {
        $status = "✗ EMPTY";
        $color = "#ef4444";
    } elseif (!in_array($row['role'], ['superadmin', 'job_manager', 'schedule_manager', 'event_manager', 'content_manager', 'student_affairs'])) {
        $status = "⚠ OLD FORMAT";
        $color = "#f59e0b";
    }
    
    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td>" . htmlspecialchars($row['admin_name']) . "</td>";
    echo "<td><strong>" . htmlspecialchars($row['role'] ?: 'EMPTY') . "</strong></td>";
    echo "<td style='color: $color; font-weight: bold;'>$status</td>";
    echo "</tr>";
    $i++;
}

echo "</table></div>";

// FINAL MESSAGE
echo "<div class='box' style='background: linear-gradient(135deg, #10b981, #34d399); color: white;'>";
echo "<h2>✅ ALL DONE!</h2>";
echo "<p style='font-size: 18px;'>Roles have been fixed! Now:</p>";
echo "<ol style='font-size: 16px;'>";
echo "<li>Close this window</li>";
echo "<li>Go to Admin Management</li>";
echo "<li>Press <strong>Ctrl + F5</strong> to clear cache</li>";
echo "<li>Click 'List of Admins'</li>";
echo "<li>All roles should now show correctly with colors!</li>";
echo "</ol>";
echo "<p><a href='../UHab/admin/admin_management/index.php' style='display: inline-block; padding: 12px 24px; background: white; color: #10b981; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 10px;'>→ Go to Admin Management</a></p>";
echo "</div>";

echo "</body></html>";

mysqli_close($con);
?>




