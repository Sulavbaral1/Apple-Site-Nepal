<?php
session_start();

// 1️⃣ Cart Validation
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "Your cart is empty. Please add items before checkout.";
    exit();
}

// 2️⃣ Calculate Total Amount (in Rs)
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'];
}

// 3️⃣ Add Service Charge (e.g., Rs. 50)
$service_charge = 50;
$total = $total + $service_charge;

// 4️⃣ Convert to Paisa
$amountInPaisa = round($total * 100);

$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://dev.khalti.com/api/v2/epayment/initiate/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => '{
        "return_url": "http://localhost/misapple/success.php",
        "website_url": "http://localhost/misapple/home.php",
        "amount": "' . $amountInPaisa . '",
        "purchase_order_id": "Order01",
        "purchase_order_name": "test",
        "customer_info": {
            "name": "Test Bahadur",
            "email": "test@khalti.com",
            "phone": "9800000001"
        }
    }',
    CURLOPT_HTTPHEADER => array(
        'Authorization: key live_secret_key_68791341fdd94846a146f0457ff7b455',
        'Content-Type: application/json',
    ),
));

$response = curl_exec($curl);

curl_close($curl);

if ($response) {
    $json = json_decode($response, true);
    if (isset($json['payment_url'])) {
        header("Location: " . $json['payment_url']);
        exit();
    } else {
        echo "Payment URL not found. Response:<br>";
        echo "<pre>" . print_r($json, true) . "</pre>";
    }
} else {
    echo "Failed to connect to Khalti API.";
}
?>