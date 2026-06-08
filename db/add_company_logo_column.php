<?php
require_once '../../db/db.php';

try {
    // Add company_logo column to jobs table if it doesn't exist
    $pdo->exec("ALTER TABLE jobs ADD COLUMN IF NOT EXISTS company_logo VARCHAR(255) DEFAULT NULL");
    echo "Successfully added company_logo column to jobs table.";
} catch(PDOException $e) {
    echo "Error adding column: " . $e->getMessage();
}
?>