<?php
session_start();

if (!isset($_GET['transaction_id']) || !isset($_GET['amount'])) {
    header("Location: cart.php");
    exit();
}

$transactionId = $_GET['transaction_id'];
$amount = $_GET['amount'];
$orderItems = $_SESSION['cart'] ?? [];
$buyerName = $_SESSION['username'] ?? 'Apple Customer';
$date = date("F j, Y, g:i a");

unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Order Receipt - Apple Nepal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=SF+Pro+Text:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'SF Pro Text', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #f5f5f7;
            margin: 0;
            padding: 0;
        }

        .apple-logo {
            text-align: center;
            margin: 30px 0 10px;
        }

        .apple-logo img {
            width: 50px;
        }

        .receipt-container {
            max-width: 700px;
            margin: 0 auto;
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        .receipt-title {
            text-align: center;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #1d1d1f;
        }

        .receipt-subtitle {
            text-align: center;
            font-size: 16px;
            color: #6e6e73;
            margin-bottom: 30px;
        }

        .summary-section {
            margin-bottom: 30px;
        }

        .summary-section p {
            font-size: 15px;
            color: #1d1d1f;
            margin: 8px 0;
        }

        .table {
            border-color: #d2d2d7;
        }

        .table th {
            background-color: #f5f5f7;
            color: #1d1d1f;
        }

        .total-row {
            font-weight: bold;
            background-color: #f2f2f5;
        }

        .btn-home {
            margin-top: 30px;
            display: block;
            text-align: center;
        }

        .btn-home a {
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 500;
            background-color: black;
            color: white;
            border-radius: 30px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-home a:hover {
            background-color: #333;
        }

        .footer-note {
            text-align: center;
            font-size: 13px;
            color: #6e6e73;
            margin-top: 40px;
        }

        @media (max-width: 600px) {
            .receipt-container {
                padding: 25px;
            }

            .receipt-title {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="apple-logo">
        <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg" alt="Apple Logo">
    </div>

    <div class="receipt-container">
        <div class="receipt-title">Thank you for your order.</div>
        <div class="receipt-subtitle">Your payment has been successfully processed.</div>

        <div class="summary-section">
            <p><strong>Transaction ID:</strong> <?= htmlspecialchars($transactionId) ?></p>
            <p><strong>Buyer Name:</strong> <?= htmlspecialchars($buyerName) ?></p>
            <p><strong>Date & Time:</strong> <?= $date ?></p>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-end">Price (NRS)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orderItems as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td class="text-end"><?= number_format($item['price'], 2) ?> NRS</td>
                    </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td>Total</td>
                    <td class="text-end"><?= number_format($amount, 2) ?> NRS</td>
                </tr>
            </tbody>
        </table>

        <div class="btn-home">
            <a href="home.php">Return to Store</a>
        </div>

        <div class="footer-note">
            This receipt confirms payment via Khalti for your Apple Nepal order.<br>
            For assistance, contact support@apple-nepal.com
        </div>
    </div>

</body>

</html>