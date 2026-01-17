<?php
$session = $_GET['s'] ?? 'INVALID';

// Auto-claim when web page loads
$claimUrl = "https://jzm.qah.mybluehost.me/website_10f009d1/claim.php?s=" . urlencode($session) . "&source=web";
@file_get_contents($claimUrl);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Verification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            text-align: center;
            padding: 20px;
        }
        .success {
            background: #d1ecf1;
            color: #0c5460;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <h1>✓ Web Verification Complete</h1>

    <div class="success">
        <p><strong>App not installed</strong></p>
        <p>Successfully verified using browser</p>
    </div>

    <p><small>Session: <?= htmlspecialchars($session) ?></small></p>

    <p style="margin-top: 30px; color: #666;">
        In production, this would connect to didit for actual age verification.
    </p>
</body>
</html>