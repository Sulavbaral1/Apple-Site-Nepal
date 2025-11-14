<?php
session_start();

// Get the selected product from URL
$product = $_GET['product'] ?? 'watch';

// Define product data
$products = [
  'watch' => [
    'title' => 'Watch',
    'subtitle' => 'Thinstant Classic',
    'price' => 'from $388 or $33.25/mo. for 12 mo.',
    'image' => 'image/applewatch.png',
    'highlight' => 'Titanium. <br>Polished to Perfection.',
    'desc' => 'Made of aerospace-grade titanium that’s polished to a mirror-like shine.',
    'feature_img' => 'image/health.jpg',
    'feature_heading' => 'Health Insights for days<br>And night',
    'feature_desc' => 'From sleep tracking to heart health notifications and more, the sensors in Series 10 help you understand your health.',
  ],
  'ipad' => [
    'title' => 'iPad',
    'subtitle' => 'Light. Bright. Delight.',
    'price' => 'from $499 or $41.58/mo. for 12 mo.',
    'image' => 'image/ipad.png',
    'highlight' => 'A canvas for creativity.',
    'desc' => 'The new iPad is your powerhouse for drawing, note-taking, and entertainment.',
    'feature_img' => 'image/iPadpro.png',
    'feature_heading' => 'Incredible power. <br>Unbelievable ease.',
    'feature_desc' => 'With the M2 chip, do everything faster—from sketching to editing videos on the go.',
  ],
  'macbook' => [
    'title' => 'macbook',
    'subtitle' => 'Light. Bright. Delight.',
    'price' => 'from $499 or $41.58/mo. for 12 mo.',
    'image' => 'image/blackmlm.jpg',
    'highlight' => 'A canvas for creativity.',
    'desc' => 'The new iPad is your powerhouse for drawing, note-taking, and entertainment.',
    'feature_img' => 'image/m4air.jpg',
    'feature_heading' => 'Incredible power. <br>Unbelievable ease.',
    'feature_desc' => 'With the M2 chip, do everything faster—from sketching to editing videos on the go.',
  ],
];

// Fallback to 'watch' if product not found
$current = $products[$product] ?? $products['watch'];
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
  </style>
</head>
<body>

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
      <li class="nav-item"><a class="nav-link" href="learnmore.php?product=watch">Watch</a></li>
      <li class="nav-item"><a class="nav-link" href="learnmore.php?product=ipad">iPad</a></li>
      <li class="nav-item"><a class="nav-link" href="#">AirPods</a></li>
    </ul>
    <div class="d-flex align-items-center gap-3">
      <a href="#" class="text-dark"><i class="fas fa-search"></i></a>
      <a href="#" class="text-dark"><i class="fas fa-shopping-cart"></i></a>
      <span class="fw-bold text-dark">Hi, <?php echo $_SESSION['username'] ?? 'Guest'; ?></span>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="text-center py-5 px-3" style="background-color: white;">
  <div class="container">
    <img src="image/Apple-Logosu.png" alt="Apple Logo" style="height: 30px;">
    <h1 class="display-5 fw-bold mt-2"><?php echo $current['title']; ?></h1>
    <h2 class="fs-2 mt-2"><?php echo $current['subtitle']; ?></h2>
    <p class="fs-4 mb-2"><?php echo $current['price']; ?></p>
    <a href="buy.php?product=<?php echo $product; ?>" class="btn btn-primary px-4 py-2 mt-3">Buy Now</a>
    <div class="mt-5">
      <img src="<?php echo $current['image']; ?>" alt="<?php echo $current['title']; ?>" class="img-fluid" style="max-height: 500px;">
    </div>
  </div>
</section>


<!-- Highlight Section -->
<section class="hero-section-2 d-flex align-items-center justify-content-center py-5" style="background-color: black;">
  <div class="container">
    <div class="row align-items-center text-center text-md-start text-white">
      <div class="col-md-4 mb-4 mb-md-0">
        <h2 class="fw-bold"><?php echo $current['highlight']; ?></h2>
      </div>
      <div class="col-md-4 mb-4 mb-md-0 text-center">
        <img src="<?php echo $current['image']; ?>" class="img-fluid" alt="<?php echo $current['title']; ?> Image">
      </div>
      <div class="col-md-4">
        <h2 class="fw-bold"><?php echo $current['desc']; ?></h2>
      </div>
    </div>
  </div>
</section>


<!-- Feature Section -->
<section class="hero-section-3 py-5 bg-light text-center">
  <div class="container">
    <img src="<?php echo $current['feature_img']; ?>" alt="Feature Image" class="img-fluid mb-4" style="max-width: 600px; width: 100%;">
    <h2 class="fw-bold display-6"><?php echo $current['feature_heading']; ?></h2>
    <p class="lead text-muted"><?php echo $current['feature_desc']; ?></p>
  </div>
</section>


<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
