<?php
session_start();
require_once '../../db/db.php';

try {
    // First, check if the semester column exists
    $check = $pdo->query("SHOW COLUMNS FROM class_schedule LIKE 'semester'");
    if ($check->rowCount() == 0) {
        // Add semester column if it doesn't exist
        $pdo->exec("ALTER TABLE class_schedule ADD COLUMN semester VARCHAR(20) NOT NULL DEFAULT '1st' AFTER department");
        echo "Added semester column<br>";
    }

    // Drop section column if it exists
    $check = $pdo->query("SHOW COLUMNS FROM class_schedule LIKE 'section'");
    if ($check->rowCount() > 0) {
        $pdo->exec("ALTER TABLE class_schedule DROP COLUMN section");
        echo "Removed section column<br>";
    }

    echo "Database structure updated successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>