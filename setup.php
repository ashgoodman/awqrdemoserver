<?php
$host = 'localhost';  // Changed to localhost
$dbname = 'jzmqahmy_awqrdemo';
$user = 'jzmqahmy_awqrdemo';
$pass = '$@user4242$@';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "CREATE TABLE IF NOT EXISTS sessions (
        session_id VARCHAR(255) PRIMARY KEY,
        source VARCHAR(50) NOT NULL,
        claimed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    $pdo->exec($sql);
    echo "Table created successfully!";

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>