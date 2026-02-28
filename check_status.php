<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restore Session | Wattex Hotspot</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .check-container {
            max-width: 400px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .status-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        input[type="text"] {
            width: 100%;
            padding: 15px;
            margin: 20px 0;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 1.1rem;
            box-sizing: border-box;
        }
        input:focus {
            border-color: var(--primary-green);
            outline: none;
        }
        .error-msg {
            color: #e74c3c;
            background: #fdedec;
            padding: 10px;
            border-radius: 5px;
            display: none;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="check-container">
    <div class="status-icon">🔄</div>
    <h2>Restore Session</h2>
    <p>Enter the M-Pesa number you used to pay to resume your internet access.</p>

    <div id="error" class="error-msg">No active subscription found for this number.</div>

    <form id="restoreForm">
        <input type="text" id="phone" placeholder="0712345678" required>
        <button type="submit" class="btn-pay">Check Status</button>
    </form>
    
    <p><a href="index.html" style="color: #888; text-decoration: none; font-size: 0.9rem;">← Back to Pricing</a></p>
</div>

<script>
    document.getElementById('restoreForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const phone = document.getElementById('phone').value;
        const errorDiv = document.getElementById('error');

        fetch(`check_payment.php?phone=${phone}`)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'active') {
                    window.location.href = "success.php?phone=" + phone;
                } else if (data.status === 'pending') {
                    window.location.href = `processing.php?phone=${phone}`;
                } else {
                    errorDiv.style.display = 'block';
                    errorDiv.innerText = "No active plan found or time has expired.";
                }
            })
            .catch(err => {
                errorDiv.style.display = 'block';
                errorDiv.innerText = "System error. Please try again.";
            });
    });
</script>

</body>
</html>