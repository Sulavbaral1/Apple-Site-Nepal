<?php
session_start();

// Simulate a database connection (Replace with your actual DB connection)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "themac"; // Replace with your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch iPhone products from the database
$sql = "SELECT * FROM products WHERE category = 'iPhone'"; // Make sure 'category' exists
$result = $conn->query($sql);

// Handle product add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $product = [
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'image' => $_POST['image']
    ];

    $_SESSION['cart'][] = $product;

    header("Location: cart.php");
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>iPhone Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="image/applelogo2.png">
    <link rel="stylesheet" href="style.css">
    <style>
        .mac-section {
            margin-top: 80px;
        }

        .video-container {
            width: 100%;
            height: 60vh;
            overflow: hidden;
            position: relative;
            margin-top: 20px;
        }

        .video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-card {
            margin-bottom: 30px;
        }

        .product-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product-card img {
            width: 100%;
            height: 600px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-white bg-white sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="home.php">
                <img src="image/Apple-Logosu.png" alt="Apple" width="24">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appleNavbar"
                aria-controls="appleNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="appleNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 text-center text-lg-start">
                    <li class="nav-item"><a class="nav-link" href="#">Mac</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">iPhone</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">iPad</a></li>
                    <li class="nav-item"><a class="nav-link" href="learnmore.php">Watch</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">AirPods</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <div class="search-wrapper me-3">
                        <i class="fas fa-search text-dark" id="searchToggle" style="cursor: pointer;"></i>
                        <input type="text" class="form-control form-control-sm search-bar"
                            placeholder="Search Apple.com">
                    </div>
                    <a href="cart.php" class="me-3 text-dark"><i class="fas fa-shopping-bag"></i></a>
                    <span class="text-dark">Welcome,
                        <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest'; ?></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- iPhone Section -->
    <section class="mac-section">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="mac-title-left">
                <h1>iPhone</h1>
            </div>
            <div class="mac-title-right">
                <h1>Designed to be loved.</h1>
            </div>
        </div>

        <!-- Full-screen Video -->
        <div class="video-container">
            <video autoplay muted loop class="video">
                <source src="video/iphone.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>

        <section class="ipad-essentials-section py-5">
            <div class="container">
                <div class="row align-items-start mb-4">
                    <div class="col-12">
                        <h2 class="ipad-essentials-title">iPhone essentials.</h2>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Card 1 -->
                    <div class="col-12 col-md-6">
                        <div class="essentials-card text-center p-4 shadow-sm h-100">
                            <h3>iPhone accessories</h3>
                            <p>Explore colorful cases, USB‑C power adapters,</p>
                            <p>MagSafe accessories, and more.</p>
                            <img src="image/iphoneacc.jpg" class="img-fluid essentials-image mt-3" alt="Apple Pencil">
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-12 col-md-6">
                        <div class="essentials-card text-center p-4 shadow-sm h-100">
                            <img src="image/airtag.webp" class="img-fluid essentials-image mb-3" alt="Apple Keyboard">
                            <h3>AirTag</h3>
                            <p>Attach one to your keys. Put another in your</p>
                            <p>backpack. If they’re misplaced, just use the Find My app.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Products Section -->
        <div class="text-center mt-5">
            <h2>Products</h2>
        </div>

        <div class="container mt-5">
            <div class="row">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($product = $result->fetch_assoc()): ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="product-card text-center">
                                <img src="<?= htmlspecialchars($product['image_url']) ?>" class="img-fluid"
                                    alt="<?= htmlspecialchars($product['name']) ?>">
                                <h3><?= htmlspecialchars($product['name']) ?></h3>
                                <p><?= htmlspecialchars($product['description']) ?></p>
                                <p>Price: Nrs.<?= htmlspecialchars($product['price']) ?></p>

                                <form method="POST">
                                    <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
                                    <input type="hidden" name="price" value="<?= htmlspecialchars($product['price']) ?>">
                                    <input type="hidden" name="image" value="<?= htmlspecialchars($product['image_url']) ?>">
                                    <!-- <button class="btn btn-primary mt-3">Buy Now</button> -->
                                    <a href="buy.php?id=<?php echo $product['id']; ?>"
                                        class="btn btn-primary mt-3">View-more</a>
                                </form>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p>No iPhone products found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer could go here -->

</body>

</html>