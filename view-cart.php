<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Apple Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="image/applelogo2.png">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-white bg-white sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="home.php">
                <img src="image/Apple-Logosu.png" alt="Apple" width="24">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appleNavbar" aria-controls="appleNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="appleNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 text-center text-lg-start">
                    <li class="nav-item"><a class="nav-link" href="#">Mac</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">iPhone</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">iPad</a></li>
                    <li class="nav-item"><a class="nav-link" href="learnmore.php">Watch</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">AirPods</a></li>
                </ul>
                <!-- Right Icons -->
                <div class="d-flex align-items-center">
                    <div class="search-wrapper me-3">
                        <i class="fas fa-search text-dark" id="searchToggle" style="cursor: pointer;"></i>
                        <input type="text" class="form-control form-control-sm search-bar" placeholder="Search Apple.com">
                    </div>
                    <a href="#" class="me-3 text-dark"><i class="fas fa-shopping-bag"></i></a>
                    <span class="text-dark">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
            </div>
        </div>
    </nav>

<div class="container mt-5">
    <h2 class="mb-4">🛒 Your Apple Cart</h2>

    <?php if (empty($cart)): ?>
        <div class="alert alert-info">Your cart is empty.</div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($cart as $index => $item): ?>
                <div class="col">
                    <div class="card h-100">
                        <img src="<?= htmlspecialchars($item['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($item['name']) ?>" style="max-height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($item['name']) ?></h5>
                            <p class="card-text">Price: $<?= htmlspecialchars($item['price']) ?></p>
                            <form action="remove-from-cart.php" method="POST">
                                <input type="hidden" name="index" value="<?= $index ?>">
                                <button type="submit" class="btn btn-danger">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Reset Cart Button -->
        <form action="clear-cart.php" method="POST">
            <button type="submit" class="btn btn-warning mt-4">Clear All Items</button>
        </form>
    <?php endif; ?>

    <div class="mt-4">
        <a href="home.php" class="btn btn-outline-dark">← Continue Shopping</a>
        <a href="checkout.php" class="btn btn-dark">Proceed to Checkout</a>
    </div>
</div>

</body>
</html>
