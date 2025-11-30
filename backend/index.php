<?php
require_once 'db.php';

echo "<h1>SDOIN Web App is Running!</h1>";

try {
    $stmt = $pdo->query("SELECT DATABASE()");
    $currentDB = $stmt->fetchColumn();
    echo "<p>Connected to database: " . $currentDB . "</p>";
} catch (PDOException $e) {
    echo "Query failed: " . $e->getMessage();
}
