<?php

require __DIR__.'/vendor/autoload.php';

// Load .env file
$envFile = __DIR__.'/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

$dbHost = $_ENV['DB_HOST'] ?? 'localhost';
$dbPort = $_ENV['DB_PORT'] ?? '3306';
$dbName = $_ENV['DB_DATABASE'] ?? 'itsov2';
$dbUser = $_ENV['DB_USERNAME'] ?? 'root';
$dbPass = $_ENV['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};port={$dbPort};dbname={$dbName}",
        $dbUser,
        $dbPass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "-- Database Schema for {$dbName}\n";
    echo "-- Generated on: " . date('Y-m-d H:i:s') . "\n";
    echo "-- Server: {$dbHost}:{$dbPort}\n\n";
    
    // Get all tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = [];
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        $tables[] = $row[0];
    }
    
    foreach ($tables as $table) {
        echo "--\n-- Table structure for `{$table}`\n--\n\n";
        
        // Get create table statement
        $stmt = $pdo->query("SHOW CREATE TABLE `{$table}`");
        $row = $stmt->fetch(PDO::FETCH_NUM);
        echo $row[1] . ";\n\n";
        
        // Get table information
        $stmt = $pdo->query("DESCRIBE `{$table}`");
        $columns = [];
        while ($col = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $columns[] = $col;
        }
        
        echo "-- Columns for `{$table}`:\n";
        foreach ($columns as $col) {
            echo "--   {$col['Field']} ({$col['Type']}) {$col['Null']} {$col['Key']} Default: {$col['Default']}\n";
        }
        echo "\n";
    }
    
    echo "--\n-- Summary\n--\n";
    echo "-- Total tables: " . count($tables) . "\n";
    echo "-- Database: {$dbName}\n";
    
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
    exit(1);
}
