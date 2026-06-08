<?php
require_once 'db.php';

try {
    // Read and execute the SQL file
    $sql = file_get_contents('update_schedule_semester.sql');
    
    // Split the SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    // Execute each statement
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }
    
    echo "Database updated successfully! The semester column has been added to the class_schedule table.";
} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>