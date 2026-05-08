<?php
if(file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
} else {
    // Fallback for Github environment
    define('DB_HOST', '127.0.0.1');
    define('DB_NAME', 'POLL');
    define('DB_USER', 'root');
    define('DB_PASS', '');
}

$host = DB_HOST;
$dbname = DB_NAME;
$username = DB_USER;
$password = DB_PASS;

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");
    
    // Create table if not exists
    $tableSql = "CREATE TABLE IF NOT EXISTS responses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        q1_path VARCHAR(255),
        q1_other VARCHAR(255),
        q2_info TEXT,
        q3_impression VARCHAR(100),
        q4_easy VARCHAR(100),
        q5_impressive TEXT,
        q6_features TEXT,
        q6_other VARCHAR(255),
        q7_recommend INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    $pdo->exec($tableSql);
    
} catch(PDOException $e) {
    die("Database Connection failed: " . $e->getMessage());
}
?>
