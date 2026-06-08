<?php
require_once '../../db/db.php';

try {
    // Add company_logo column to jobs table
    $pdo->exec("ALTER TABLE jobs ADD COLUMN company_logo VARCHAR(255) AFTER company_name");
    echo "Successfully added company_logo column to jobs table.";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>