<?php
$conn = new mysqli("localhost", "root", "", "wifi_billing");

// 1. Credentials
$consumerKey = 'YOUR_KEY'; 
$consumerSecret = 'YOUR_SECRET';
$BusinessShortCode = '174379'; // Sandbox
$Passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';
$timestamp = date('YmdHis');
$password = base64_encode($BusinessShortCode.$Passkey.$timestamp);

// 2. Get Access Token
$curl = curl_init('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Authorization: Basic '.base64_encode($consumerKey.':'.$consumerSecret)]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
$auth = json_decode(curl_exec($curl));

// 3. Request STK Push
$phone = "254" . substr($_POST['phone'], -9);
$amount = $_POST['amount'];

$stkData = [
    'BusinessShortCode' => $BusinessShortCode, 'Password' => $password, 'Timestamp' => $timestamp,
    'TransactionType' => 'CustomerPayBillOnline', 'Amount' => $amount, 'PartyA' => $phone,
    'PartyB' => $BusinessShortCode, 'PhoneNumber' => $phone, 'CallBackURL' => 'https://yourdomain.com/callback.php',
    'AccountReference' => 'WiFi', 'TransactionDesc' => 'Payment'
];

$curl = curl_init('https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest');
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type:application/json','Authorization:Bearer '.$auth->access_token]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($stkData));
$response = curl_exec($curl);

// 4. Save Pending Request
$res = json_decode($response);
if($res->ResponseCode == "0"){
    $conn->query("INSERT INTO users (phone, checkout_id, status) VALUES ('$phone', '$res->CheckoutRequestID', 'pending')");
}
echo $response;
?>