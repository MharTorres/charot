<?php
$host = 'sdoin_db';     // Docker service name
$port = 3306;           // container port
$dbname = 'sdoin';      // your actual database name
$user = 'root';
$pass = 'soulgain15';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully!";
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
