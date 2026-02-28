<?php
$conn = new mysqli("localhost", "root", "", "wifi_billing");
$phone = isset($_GET['phone']) ? "254" . substr($_GET['phone'], -9) : '';

// Fetch expiry date
$stmt = $conn->prepare("SELECT expiry_date FROM users WHERE phone = ? AND status = 'active'");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header("Location: index.html");
    exit();
}

$expiry = new DateTime($user['expiry_date']);
$now = new DateTime();
$interval = $now->diff($expiry);
$timeLeft = $interval->format('%h Hours, %i Minutes');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome Online | Wattex</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="margin-top: 50px;">
        <div class="card" style="border-top: 5px solid var(--primary-green);">
            <h1 style="color: var(--primary-green);">You are Connected!</h1>
            <p>Welcome to <b>Wattex Hotspot</b> high-speed fiber.</p>
            
            <div style="background: #f9f9f9; padding: 20px; border-radius: 10px; margin: 20px 0;">
                <span style="color: #666; font-size: 0.9rem;">TIME REMAINING</span>
                <div style="font-size: 1.5rem; font-weight: bold; color: var(--dark-green);">
                    <?php echo $timeLeft; ?>
                </div>
            </div>

            <button onclick="window.location.href='https://www.google.com'" class="btn-pay">Start Browsing Now</button>
            <p style="font-size: 0.8rem; color: #999; margin-top: 15px;">Phone: +<?php echo $phone; ?></p>
        </div>
    </div>
    <footer class="footer-contacts">
    <div class="contact-section">
        <h3>Need Help?</h3>
        <p>If you experience any issues with your connection or payment:</p>
        
        <div class="contact-links">
            <a href="tel:+254115763265" class="contact-item">
                <span>📞</span> Call: 0115763265
            </a>
            <a href="https://wa.me/254115763265" class="contact-item">
                <span>💬</span> WhatsApp Support
            </a>
        </div>
    </div>

    <div class="social-section">
        <h3>Follow Us</h3>
        <div class="social-icons">
            <a href="#" class="soc-icon">Facebook</a>
            <a href="#" class="soc-icon">Instagram</a>
            <a href="#" class="soc-icon">Twitter</a>
        </div>
    </div>
    <div class="copyright">
        &copy; 2026 HIGH GRADE Hotspot. All rights reserved.
    </div>
</footer>

</body>
</html>