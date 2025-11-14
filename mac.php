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

// Fetch Mac products from the database
$sql = "SELECT * FROM products WHERE category = 'Mac'"; // Assuming you have a 'category' column
$result = $conn->query($sql);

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
    <title>Mac Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="image/applelogo2.png">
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
            max-width: 100%;
            height: auto;
            margin-bottom: 15px;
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
                    <li class="nav-item"><a class="nav-link" href="#">iPhone</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">iPad</a></li>
                    <li class="nav-item"><a class="nav-link" href="learnmore.php">Watch</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">AirPods</a></li>
                </ul>
                <!-- Right Icons -->
                <div class="d-flex align-items-center">
                    <div class="search-wrapper me-3">
                        <i class="fas fa-search text-dark" id="searchToggle" style="cursor: pointer;"></i>
                        <input type="text" class="form-control form-control-sm search-bar"
                            placeholder="Search Apple.com">
                    </div>
                    <a href="#" class="me-3 text-dark"><i class="fas fa-shopping-bag"></i></a>
                    <span class="text-dark">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mac Section -->
    <section class="mac-section">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="mac-title-left">
                <h1>MAC</h1>
            </div>
            <div class="mac-title-right">
                <h2>If you can dream it,</h2>
                <h1>Mac can do it.</h1>
            </div>
        </div>

        <!-- Full-screen Video -->
        <div class="video-container">
            <video autoplay muted loop class="video">
                <source src="video/macvid.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>

        <!-- Products Section -->
        <div class="text-center mt-5">
            <h2>Products</h2>
        </div>

        <!-- Product Images and Buy Buttons -->
        <div class="container mt-4">
            <div class="row">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($product = $result->fetch_assoc()): ?>
                        <div class="col-12 col-md-6">
                            <div class="product-card text-center">
                                <img src="<?= htmlspecialchars($product['image_url']) ?>" class="img-fluid"
                                    alt="<?= htmlspecialchars($product['name']) ?>">
                                <h3><?= htmlspecialchars($product['name']) ?></h3>
                                <p><?= htmlspecialchars($product['description']) ?></p>
                                <p>Price: Nrs.<?= htmlspecialchars($product['price']) ?></p>
                                <form method="POST" action="khalti.php">
                                    <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
                                    <input type="hidden" name="price" value="<?= htmlspecialchars($product['price']) ?>">
                                    <input type="hidden" name="image" value="<?= htmlspecialchars($product['image_url']) ?>">
                                    <a href="buy.php?id=<?php echo $product['id']; ?>"
                                        class="btn btn-primary mt-3">View-more</a>

                                </form>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No products found.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer Code Here (Add the Footer code you already have) -->

</body>

</html>