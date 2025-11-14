<!-- register.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Apple Store Nepal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #000000, #434343);
      color: white;
    }
    .form-control {
      background-color: #1c1c1e;
      color: white;
      border: none;
      border-bottom: 2px solid #555;
    }
    .form-control:focus {
      box-shadow: none;
      border-color: #0071e3;
    }
    .btn-apple {
      background-color: #0071e3;
      color: white;
      border-radius: 30px;
    }
    .card {
      background-color: #121212;
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(0,0,0,0.6);
    }
  </style>
</head>
<body>
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-5 w-100" style="max-width: 500px;">
      <h2 class="text-center mb-4">Create Apple ID</h2>
      <form action="register_backend.php" method="POST">
        <div class="mb-3">
          <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button type="submit" class="btn btn-apple w-100">Register</button>
      </form>
      <p class="text-center mt-3">Already have an Apple ID? <a href="login.php" style="color: #0071e3;">Log In</a></p>
    </div>
  </div>
</body>
</html>
