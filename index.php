<?php
session_start();

$session = bin2hex(random_bytes(8));
$url = "https://jzm.qah.mybluehost.me/website_10f009d1/v.php?s=$session";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgeWallet Demo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            text-align: center;
            padding: 20px;
        }
        #qrcode {
            margin: 20px auto;
            display: inline-block;
        }
        #status {
            font-size: 20px;
            margin-top: 20px;
            padding: 15px;
            background: #f0f0f0;
            border-radius: 5px;
        }
        .success-app {
            background: #d4edda;
            color: #155724;
        }
        .success-web {
            background: #d1ecf1;
            color: #0c5460;
        }

        /* Responsive visibility */
        .mobile-only { display: none; }
        .desktop-only { display: block; }

        @media (max-width: 768px) {
            .mobile-only { display: block; }
            .desktop-only { display: none; }
        }

        /* Mobile button styling */
        .btn-verify {
            display: inline-block;
            padding: 20px 40px;
            margin: 20px;
            font-size: 20px;
            background: #007bff;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            font-weight: bold;
        }

        .btn-verify:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <h1>AgeWallet Demo</h1>
    <h2>Scan to Verify Age</h2>

    <!-- Desktop: Show QR Code -->
    <div class="desktop-only">
        <div id="qrcode"></div>
        <p><small>Session: <?= $session ?></small></p>
    </div>

    <!-- Mobile: Show Button -->
    <div class="mobile-only">
        <a href="v.php?s=<?= $session ?>" class="btn-verify">
            Begin Verification
        </a>
    </div>

    <div id="status">Waiting for verification...</div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        // Generate QR code (only visible on desktop)
        new QRCode(document.getElementById("qrcode"), {
            text: "<?= $url ?>",
            width: 300,
            height: 300
        });

        // Poll for status
        const statusDiv = document.getElementById('status');
        console.log('Polling started for session: <?= $session ?>');

        setInterval(async () => {
            console.log('Polling now...');
            try {
                const res = await fetch('status.php?s=<?= $session ?>');
                console.log('Response received:', res.status);
                const data = await res.json();
                console.log('Data:', data);

                if (data.claimed) {
                    if (data.source === 'app') {
                        statusDiv.textContent = '✓ Verified via App!';
                        statusDiv.className = 'success-app';
                    } else {
                        statusDiv.textContent = '✓ Verified via Browser!';
                        statusDiv.className = 'success-web';
                    }
                }
            } catch (e) {
                console.error('Poll error:', e);
            }
        }, 1000);
    </script>
</body>
</html>