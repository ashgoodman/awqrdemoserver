<?php
header('Content-Type: application/json');

$session = $_GET['s'] ?? null;

if (!$session) {
    echo json_encode(['claimed' => false, 'source' => null]);
    exit;
}


$host = 'localhost';  // Changed to localhost
$dbname = 'jzmqahmy_awqrdemo';
$user = 'jzmqahmy_awqrdemo';
$pass = '$@user4242$@';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT source, UNIX_TIMESTAMP(claimed_at) as time FROM sessions WHERE session_id = ?");
    $stmt->execute([$session]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        echo json_encode([
            'claimed' => true,
            'source' => $result['source'],
            'time' => (int)$result['time']
        ]);
    } else {
        echo json_encode(['claimed' => false, 'source' => null]);
    }

} catch(PDOException $e) {
    echo json_encode(['claimed' => false, 'source' => null, 'error' => $e->getMessage()]);
}
?>