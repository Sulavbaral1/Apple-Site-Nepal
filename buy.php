<?php
session_start();
$id = $_GET['id'];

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
$sql = "SELECT * FROM products WHERE id = $id"; // Assuming you have a 'category' column
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Learn More – Apple Store Nepal</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="icon" type="image/png" href="image/applelogo2.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
    .hero-learn {
      min-height: 70vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      background-color: #f5f5f7;
      padding: 60px 20px;
    }
    .hero-learn h1 {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 20px;
    }
    .hero-learn p {
      font-size: 1.1rem;
      color: #555;
    }

    .cart-count {
    display: none;
    position: absolute;
    top: -8px;
    right: -8px;
    font-size: 12px;
   }

  </style>
</head>
<body>
<?php if ($result->num_rows > 0): ?>
  <?php while ($product = $result->fetch_assoc()): ?>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-3">
<a class="navbar-brand" href="home.php">
      <img src="image/Apple-Logosu.png" alt="Apple" width="24">
  </a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarApple" aria-controls="navbarApple" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarApple">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0 mx-auto text-center text-lg-start">
      <li class="nav-item"><a class="nav-link" href="#">Mac</a></li>
      <li class="nav-item"><a class="nav-link" href="#">iPhone</a></li>
      <li class="nav-item"><a class="nav-link" href="#">iPad</a></li>
      <li class="nav-item"><a class="nav-link" href="learnmore.php">Watch</a></li>
      <li class="nav-item"><a class="nav-link" href="#">AirPods</a></li>
    </ul>
    <div class="d-flex align-items-center gap-3">
      <a href="#" class="text-dark"><i class="fas fa-search"></i></a>
      <div class="d-flex align-items-center gap-3">
    <a href="#" class="text-dark"><i class="fas fa-search"></i></a>
     <a href="cart.php" class="btn btn-outline-light">
        Cart
        <span class="badge bg-primary">
            <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
        </span>
    </a>

</div>
      <span class="fw-bold text-dark">Hi, <?php echo $_SESSION['username'] ?? 'Guest'; ?></span>
    </div>
  </div>
</nav>

<div class="container my-5">
  <div class="row">
    
    <!-- Left Side -->
    <div class="col-lg-6 col-md-12">
      <!-- Title and Price -->
      <h2 class="fw-bold"><?php echo $product['name'] ?></h2>
      <p class="text-muted">From $ <?php echo $product['price'] ?></p>

      <!-- Carousel -->
      <div id="watchCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="<?php echo $product['image_url'] ?>" class="d-block w-100 rounded" alt="Watch Image 1">
          </div>
          
          
        </div>
      </div>
    </div>
<!-- Right Side -->
<div class="col-lg-6 col-md-12 mt-5 mt-lg-0">
  <h4 class="fw-semibold text-end text-lg-start">Case. Let’s start with your material and finish</h4>



 <!-- Payment Options Section -->
<div class="mt-4">

<h5 class="fw-bold mb-3">Payment options.</h5>

<!-- Payment Box -->
<div class="border rounded p-3 bg-white d-flex flex-wrap justify-content-between align-items-center">
  <div>
    <p class="mb-1 fw-bold">Buy</p>
    <p class="mb-0 text-muted" id="totalPriceBox">$<?php echo $product['price'] ?></p> <!-- Default, will update with JS -->
  </div>
  <div class="text-end">
    <p class="mb-0 text-muted">Pay the total amount</p>
  </div>
</div>

<!-- Out of box -->
<div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
  <div>
    <p class="mb-0 fw-bold" id="finalPrice">$<?php echo $product['price'] ?></p> <!-- Will update via JS -->
    <p class="mb-0 text-muted">One-time payment</p>
  </div>
  <form action="iphone.php" method="POST">
        <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
          <input type="hidden" name="price" value="<?= htmlspecialchars($product['price']) ?>">
            <input type="hidden" name="image" value="<?= htmlspecialchars($product['image_url']) ?>">
              <button class="btn btn-primary mt-3">Add-to-cart</button>
   </form>


</div>
</div>
</div>
  </div>
</div>
<?php endwhile; ?>
            <?php else: ?>
                <p>No products found.</p>
            <?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    updateCartBadge();

    // Event listener for material change
    window.updateMaterial = function(material, price) {
        document.getElementById("productMaterial").value = material;
        document.getElementById("productPrice").value = `$${price}`;
        document.getElementById("totalPriceBox").textContent = `$${price}`;
        document.getElementById("finalPrice").textContent = `$${price}`;
    };

    // Add to cart
    const addToCartButton = document.querySelector("#cartForm button");
    if (addToCartButton) {
        addToCartButton.addEventListener('click', function (e) {
            e.preventDefault();
            addToCart();
        });
    }

    function addToCart() {
        const productName = document.getElementById("productName").value;
        const productMaterial = document.getElementById("productMaterial").value;
        const productPrice = document.getElementById("productPrice").value;
        const productImage = "image/buy1.jpg"; // You can improve this by making it dynamic

        const newItem = {
            name: productName,
            material: productMaterial,
            price: productPrice,
            image: productImage
        };

        let cart = localStorage.getItem("cart");
        cart = cart ? JSON.parse(cart) : [];
        cart.push(newItem);
        localStorage.setItem("cart", JSON.stringify(cart));

        updateCartBadge();

        // Optional: Redirect to cart
        window.location.href = "cart.php";
    }

    function updateCartBadge() {
    const cart = localStorage.getItem("cart");
    const cartItems = cart ? JSON.parse(cart) : [];
    const cartCount = cartItems.length;
    const badge = document.querySelector(".cart-count");

    if (badge) {
        if (cartCount > 0) {
            badge.textContent = cartCount;
            badge.style.display = "inline-block";
        } else {
            badge.style.display = "none"; // Hide if empty
        }
    }
}

});
</script>

</body>
</html>
