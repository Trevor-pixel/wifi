<?php
$conn = new mysqli("localhost", "root", "", "wifi_billing");

if (isset($_GET['action']) && $_GET['action'] == 'kick') {
    $id = $_GET['id'];
    // Update status to expired
    $conn->query("UPDATE users SET status='expired' WHERE id=$id");
    
    // INTEGRATION: Add your Router API call here to actually drop the connection
    
    header("Location: admin.php?msg=User Disconnected");
}
?>