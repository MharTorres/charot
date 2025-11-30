<?php
require_once 'db.php';

try {
    $stmt = $pdo->query("SELECT DATABASE()");
    $currentDB = $stmt->fetchColumn();
    echo "Connected to database: " . $currentDB;
} catch (PDOException $e) {
    echo "Query failed: " . $e->getMessage();
}
?>
