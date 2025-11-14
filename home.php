<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Apple Store Nepal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="image/applelogo2.png">
    <script src="https://kit.fontawesome.com/yourFontAwesomeKit.js" crossorigin="anonymous"></script>
    <!-- Replace with your actual kit -->
</head>

<body>

    <!-- 🌟 Apple Navbar -->
    <nav class="navbar navbar-expand-lg navbar-white bg-white sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="image/Apple-Logosu.png" alt="Apple" width="24">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appleNavbar"
                aria-controls="appleNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="appleNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 text-center text-lg-start">
                    <li class="nav-item"><a class="nav-link" href="mac.php">Mac</a></li>
                    <li class="nav-item"><a class="nav-link" href="iphone.php">iPhone</a></li>
                    <li class="nav-item"><a class="nav-link" href="iPad.php">iPad</a></li>
                    <li class="nav-item"><a class="nav-link" href="watch.php">Watch</a></li>
                    <li class="nav-item"><a class="nav-link" href="airpods.php">AirPods</a></li>
                </ul>

                <div class="d-flex align-items-center">
                    <div class="search-wrapper me-3">
                        <i class="fas fa-search text-dark" id="searchToggle" style="cursor: pointer;"></i>
                        <input type="text" class="form-control form-control-sm search-bar d-none"
                            placeholder="Search Apple.com">
                    </div>
                    <a href="#" class="me-3 text-dark"><i class="fas fa-shopping-bag"></i></a>
                    <span class="text-dark">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- 🕰 Apple Watch Hero -->
    <section class="hero-section d-flex align-items-center justify-content-center text-center bg-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                    <img src="image/Apple-Logosu.png" alt="Apple Logo" class="mb-3" style="width: 40px;">
                    <h2 class="display-6 fw-semibold text-dark">Watch</h2>
                    <h1 class="display-4 fw-bold text-dark">Series 10</h1>
                    <p class="lead text-dark">Thinstant Classic</p>
                    <div class="mt-4">
                        <a href="learnmore.php?product=watch" class="btn btn-primary me-2">Learn More</a>
                        <a href="watch.php" class="btn btn-outline-dark">Buy</a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <img src="image/applewatch.png" alt="Apple Watch Series 10" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- 📱 iPad Pro Hero -->
    <section class="hero-section-2 d-flex align-items-center justify-content-center text-center bg-black py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                    <img src="image/applelogo2.png" alt="Apple Logo" class="mb-3" style="width: 40px;">
                    <h2 class="display-6 fw-semibold text-white">iPad Pro</h2>
                    <h1 class="display-4 fw-bold text-white">Unbelievably Thin. Incredibly Powerful</h1>
                    <div class="mt-4">
                        <a href="learnmore.php?product=ipad" class="btn btn-primary me-2">Learn More</a>
                        <a href="iPad.php" class="btn btn-outline-light">Buy</a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <img src="image/ipad.png" alt="iPad Pro" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- 💻 MacBook Air Hero -->
    <section class="hero-section-3 py-5 bg-white">
        <div class="container">
            <div class="row align-items-center flex-column-reverse flex-lg-row">
                <div class="col-lg-6 text-center text-lg-start">
                    <div class="d-flex justify-content-center justify-content-lg-start align-items-center mb-3">
                        <img src="image/Apple-Logosu.png" alt="Apple Logo" style="width: 30px; margin-right: 10px;">
                        <h1 class="fw-bold text-dark mb-0">MacBook Air</h1>
                    </div>
                    <h2 class="fw-bold text-dark">Thin and Light</h2>
                    <h3 class="fw-normal text-secondary">High performance</h3>
                    <div class="mt-4">
                        <a href="learnmore.php?product=macbook" class="btn btn-primary me-2">Learn More</a>
                        <a href="mac.php" class="btn btn-outline-dark">Buy</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center mb-4 mb-lg-0">
                    <img src="image/macbookair.png" alt="MacBook Air" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- JS Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('searchToggle').addEventListener('click', function () {
            const searchBar = document.querySelector('.search-bar');
            searchBar.classList.toggle('d-none');
            searchBar.focus();
        });
    </script>

</body>

</html>