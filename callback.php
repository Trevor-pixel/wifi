<?php
$conn = new mysqli("localhost", "root", "", "wifi_billing");
$data = json_decode(file_get_contents('php://input'));

if ($data->Body->stkCallback->ResultCode == 0) {
    $checkoutID = $data->Body->stkCallback->CheckoutRequestID;
    
    // Set expiry to 24 hours from now
    $expiry = date('Y-m-d H:i:s', strtotime('+24 hours'));
    
    // Activate User
    $conn->query("UPDATE users SET status='active', expiry_date='$expiry' WHERE checkout_id='$checkoutID'");
    
    // INTEGRATION POINT: Add command here to white-list MAC address in your Router
}
?>