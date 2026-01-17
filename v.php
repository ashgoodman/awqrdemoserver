<?php
$session = $_GET['s'] ?? 'INVALID';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opening AgeWallet...</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px 20px;
        }
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <h2>Opening AgeWallet...</h2>
    <div class="spinner"></div>
    <p id="message">Attempting to open app...</p>

    <script>
        const session = '<?= $session ?>';

        // Try to open app
        window.location = 'awdemo://verify?session=' + session;

        // Poll to see if app claimed it
        let checks = 0;
        const poll = setInterval(async () => {
            try {
                const res = await fetch('https://jzm.qah.mybluehost.me/website_10f009d1/status.php?s=' + session);
                const data = await res.json();

                if (data.claimed && data.source === 'app') {
                    clearInterval(poll);
                    document.body.innerHTML = '<h1 style="color: green;">✓ Verified in App!</h1><p>You can close this page.</p>';
                } else if (++checks > 6) { // 3 seconds (500ms * 6)
                    clearInterval(poll);
                    document.getElementById('message').textContent = 'App not found, redirecting to web...';
                    setTimeout(() => {
                        window.location = 'https://jzm.qah.mybluehost.me/website_10f009d1/web.php?s=' + session;
                    }, 500);
                }
            } catch (e) {
                console.error('Poll error:', e);
            }
        }, 500);
    </script>
</body>
</html>