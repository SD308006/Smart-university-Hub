<?php
require_once '../../db/db.php';

try {
    // Create or modify jobs table with all required columns
    $pdo->exec("CREATE TABLE IF NOT EXISTS jobs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        company_name VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        deadline DATE NOT NULL,
        category VARCHAR(100) NOT NULL,
        location VARCHAR(255),
        salary VARCHAR(100),
        requirements TEXT,
        company_logo VARCHAR(255),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");

    // Add company_logo column if it doesn't exist
    $pdo->exec("ALTER TABLE jobs ADD COLUMN IF NOT EXISTS company_logo VARCHAR(255) DEFAULT NULL");
    
    echo "Successfully set up jobs table with company_logo column.";
} catch(PDOException $e) {
    echo "Error setting up table: " . $e->getMessage();
}
?>