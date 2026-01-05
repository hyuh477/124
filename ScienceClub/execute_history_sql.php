<?php
include("pdo.php");

try {
    $sql = file_get_contents('update_schema_history.sql');
    $pdo->exec($sql);
    echo "SQL update executed successfully.\n";
} catch (Exception $e) {
    echo "Error executing SQL: " . $e->getMessage() . "\n";
}
?>
