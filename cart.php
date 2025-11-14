<?php
// Prevent browser caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

session_start();

// Handle add/remove items in cart
if (isset($_GET['add'])) {
  $product = [
    'name' => 'Apple Watch Series 10',
    'image' => 'image/buy1.jpg',
    'price' => 399
  ];

  if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
  }

  $_SESSION['cart'][] = $product;
}

if (isset($_GET['remove'])) {
  $index = $_GET['remove'];
  if (isset($_SESSION['cart'][$index])) {
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
  }
}

// Calculate total
$total = 0;
if (isset($_SESSION['cart'])) {
  foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'];
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Your Cart</title>
  <link href="style.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
    .cart-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      padding: 15px;
      border-bottom: 1px solid #ccc;
      flex-wrap: wrap;
    }

    .cart-item img {
      width: 100px;
      height: auto;
      border-radius: 10px;
    }

    .cart-item p {
      margin: 0;
      flex: 1;
      font-size: 16px;
    }

    .cart-item a.btn {
      white-space: nowrap;
    }

    .cart-details {
      flex: 1;
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-3">
    <a class="navbar-brand" href="#">
      <img src="image/Apple-Logosu.png" alt="Apple" width="24" />
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarApple">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarApple">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 mx-auto text-center text-lg-start">
        <li class="nav-item"><a class="nav-link" href="#">Mac</a></li>
        <li class="nav-item"><a class="nav-link" href="#">iPhone</a></li>
        <li class="nav-item"><a class="nav-link" href="#">iPad</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Watch</a></li>
        <li class="nav-item"><a class="nav-link" href="#">AirPods</a></li>
      </ul>
      <div class="d-flex align-items-center gap-3">
        <a href="#" class="text-dark"><i class="fas fa-search"></i></a>
        <a href="cart.php" class="text-dark"><i class="fas fa-shopping-cart"></i></a>
        <span class="fw-bold text-dark">Hi, <?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?></span>
      </div>
    </div>
  </nav>

  <!-- Cart Content -->
  <div class="container my-5">
    <h2 class="fw-bold mb-4">Your Bag</h2>
    <div id="cartItems">
      <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
        <?php foreach ($_SESSION['cart'] as $index => $item): ?>
          <div class="cart-item">
            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" />
            <div class="cart-details">
              <p><?= htmlspecialchars($item['name']) ?></p>
              <p>Nrs.<?= htmlspecialchars($item['price']) ?></p>
            </div>
            <a href="?remove=<?= $index ?>" class="btn btn-danger">Remove</a>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>Your cart is empty.</p>
      <?php endif; ?>
    </div>

    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
      <div class="mt-4 text-end total-box">
        <h5>Total: <span id="cartTotalPrice" class="text-primary">Nrs.<?= $total ?></span></h5>
        <a href="khalti.php"><button id="khaltiCheckoutBtn" class="btn btn-success mt-3">Proceed to Checkout</button></a>
      </div>
    <?php endif; ?>
  </div>

  <!-- Khalti script (external) -->
  <script src="https://khalti.com/static/khalti-checkout.js"></script>

  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Khalti Configuration -->
  <script>
    const khaltiConfig = {
      publicKey: "test_public_key_dc74e7d6c3db41eeb55efb6a22b6b86a",
      productIdentity: "order_<?= time() ?>",
      productName: "Elegance Cart Purchase",
      productUrl: "http://localhost/cart.php",
      amount: <?= $total * 100 ?>,

      eventHandler: {
        onSuccess(payload) {
          console.log("✅ Payment Success:", payload);
          alert("Test Payment Successful! Transaction ID: " + payload.idx);
        },
        onError(error) {
          console.log("❌ Payment Error:", error);
          alert("Payment Failed. Please try again.");
        },
        onClose() {
          console.log("⛔ Khalti Widget Closed");
        }
      }
    };

    const checkout = new KhaltiCheckout(khaltiConfig);

    document.getElementById("khaltiCheckoutBtn").addEventListener("click", function () {
      checkout.show({ amount: <?= $total * 100 ?> });
    });
  </script>

</body>

</html>