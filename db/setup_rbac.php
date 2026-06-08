<?php
// Database setup for Role-Based Access Control (RBAC) system
// Using mysqli to match existing admin system

$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'university_hub';

$con = mysqli_connect($hname, $uname, $pass, $db);

if (!$con) {
    die("Cannot Connect to Database: " . mysqli_connect_error() . "\n");
}

echo "Connected to database successfully!\n";

// Add role and company_name columns to admin_log table
$query = "ALTER TABLE admin_log
          ADD COLUMN IF NOT EXISTS role ENUM('superadmin', 'employee_admin', 'university_staff') DEFAULT 'employee_admin',
          ADD COLUMN IF NOT EXISTS company_name VARCHAR(255) NULL,
          ADD COLUMN IF NOT EXISTS created_by INT NULL,
          ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP";

if (mysqli_query($con, $query)) {
    echo "Admin table altered successfully!\n";
} else {
    echo "Error altering admin table: " . mysqli_error($con) . "\n";
}

// Check if superadmin exists
$query = "SELECT COUNT(*) as count FROM admin_log WHERE role = 'superadmin'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$superadmin_count = $row['count'];

if ($superadmin_count == 0) {
    // Create default superadmin
    $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $query = "INSERT INTO admin_log (admin_name, admin_pass, role, company_name) VALUES ('superadmin', '$admin_pass', 'superadmin', 'System')";

    if (mysqli_query($con, $query)) {
        echo "Default superadmin created with username: superadmin, password: admin123\n";
    } else {
        echo "Error creating superadmin: " . mysqli_error($con) . "\n";
    }
} else {
    echo "Superadmin already exists.\n";
}

// Add company_id to jobs table if it doesn't exist
$query = "ALTER TABLE jobs ADD COLUMN IF NOT EXISTS company_id VARCHAR(255) NULL";
if (mysqli_query($con, $query)) {
    echo "Jobs table altered successfully!\n";
} else {
    echo "Error altering jobs table: " . mysqli_error($con) . "\n";
}

// Update existing jobs to set company_id from company_name
$query = "UPDATE jobs SET company_id = company_name WHERE company_id IS NULL OR company_id = ''";
if (mysqli_query($con, $query)) {
    echo "Existing jobs updated with company_id!\n";
} else {
    echo "Error updating jobs: " . mysqli_error($con) . "\n";
}

echo "RBAC database setup completed successfully!\n";

mysqli_close($con);
?>