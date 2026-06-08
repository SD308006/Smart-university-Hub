<?php
/**
 * Create student_projects table if it doesn't exist
 * Run this file once to set up the table in your database
 * Or access via browser: http://localhost/Final_year/db/create_student_projects_table.php
 */

$con = mysqli_connect("localhost", "root", "", "university_hub");

if (!$con) {
    die("❌ Database connection failed: " . mysqli_connect_error());
}

// Create student_projects table
$sql = "CREATE TABLE IF NOT EXISTS student_projects (
    id INT(11) NOT NULL AUTO_INCREMENT,
    student_id INT(11) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    thumbnail VARCHAR(255) DEFAULT NULL,
    project_folder VARCHAR(255) DEFAULT NULL,
    project_file VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY student_id (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($con, $sql)) {
    echo "✅ student_projects table created successfully!<br>";
    echo "The table is now ready to use.<br>";
} else {
    echo "❌ Error creating table: " . mysqli_error($con) . "<br>";
}

mysqli_close($con);
?>
