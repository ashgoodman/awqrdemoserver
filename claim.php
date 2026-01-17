<?php
header('Content-Type: application/json');

$session = $_GET['s'] ?? null;
$source = $_GET['source'] ?? 'app';

if (!$session) {
    echo json_encode(['ok' => false, 'error' => 'No session']);
    exit;
}


$host = 'localhost';  // Changed to localhost
$dbname = 'jzmqahmy_awqrdemo';
$user = 'jzmqahmy_awqrdemo';
$pass = '$@user4242$@';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("INSERT INTO sessions (session_id, source) VALUES (?, ?)
                          ON DUPLICATE KEY UPDATE source = ?, claimed_at = CURRENT_TIMESTAMP");
    $stmt->execute([$session, $source, $source]);

    echo json_encode(['ok' => true, 'session' => $session, 'source' => $source]);

} catch(PDOException $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
?>