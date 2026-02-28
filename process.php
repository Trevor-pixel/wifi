<?php
// 1. Get the phone number from the URL
$phone = isset($_GET['phone']) ? htmlspecialchars($_GET['phone']) : '';

// 2. Redirect back if no phone is provided (security check)
if (empty($phone)) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirming Payment | Wattex</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .processing-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 80vh;
            padding: 20px;
        }

        .phone-display {
            background: #e8f5e9;
            color: var(--dark-green);
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: bold;
            margin-bottom: 20px;
            border: 1px solid var(--primary-green);
        }

        .loader-ring {
            display: inline-block;
            width: 80px;
            height: 80px;
            border: 8px solid #f3f3f3;
            border-radius: 50%;
            border-top: 8px solid var(--primary-green);
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .status-text {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 10px;
        }

        .instruction-box {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            max-width: 350px;
        }
    </style>
</head>
<body>

    <div class="processing-wrapper">
        <div class="loader-ring"></div>
        
        <div class="phone-display">
            Request sent to: <?php echo $phone; ?>
        </div>

        <div class="instruction-box">
            <p class="status-text"><b>Waiting for M-Pesa...</b></p>
            <p>Please check your phone and enter your <b>M-Pesa PIN</b>.</p>
            <p style="font-size: 0.8rem; color: #999;">Do not close this window. We will automatically connect you once the transaction is complete.</p>
            <div id="timer" style="font-weight: bold; color: var(--primary-green);">Refreshing in: 5s</div>
        </div>
    </div>

    <script>
        // Pass the PHP variable to JavaScript
        const userPhone = "<?php echo $phone; ?>";
        let countdown = 5;

        function checkPaymentStatus() {
            // Call the checker script we created earlier
            fetch(`check_payment.php?phone=${userPhone}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'active') {
                        // Success! Redirect to the landing page
                        window.location.href = "success.php";
                    }
                })
                .catch(err => console.error("Checking error:", err));
        }

        // Run the check every 5 seconds
        setInterval(() => {
            countdown--;
            document.getElementById('timer').innerText = `Refreshing in: ${countdown}s`;
            
            if (countdown <= 0) {
                checkPaymentStatus();
                countdown = 5; // Reset timer
            }
        }, 1000);
    </script>
</body>
</html>