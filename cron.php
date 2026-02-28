<?php
$conn = new mysqli("localhost", "root", "", "wifi_billing");
$now = date('Y-m-d H:i:s');

// Find expired users
$result = $conn->query("SELECT phone FROM users WHERE expiry_date <= '$now' AND status='active'");

while($row = $result->fetch_assoc()) {
    $phone = $row['phone'];
    // ROUTER COMMAND: kick_user($phone);
    $conn->query("UPDATE users SET status='expired' WHERE phone='$phone'");
}
?>