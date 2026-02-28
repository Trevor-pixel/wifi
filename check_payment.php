<?php
$conn = new mysqli("localhost", "root", "", "wifi_billing");
$phone = "254" . substr($_GET['phone'], -9);

$result = $conn->query("SELECT status FROM users WHERE phone='$phone' ORDER BY id DESC LIMIT 1");
$row = $result->fetch_assoc();

echo json_encode(['status' => $row['status']]);
?>