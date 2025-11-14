<?php
ob_start(); // Avoid header issues on redirects
session_start();

$conn = new mysqli("127.0.0.1", "root", "sulav123", "themac");

// Check connection gracefully
if ($conn->connect_error) {
  die("Database connection failed: " . htmlspecialchars($conn->connect_error));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $action = $_POST['action'] ?? '';

  if ($action === 'register') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_raw = $_POST['password'] ?? '';

    // Basic validation (extend as needed)
    if (!$name || !$email || !$password_raw) {
      $message = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $message = "Invalid email address.";
    } else {
      $password = password_hash($password_raw, PASSWORD_DEFAULT);

      $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
      $check->bind_param("s", $email);
      $check->execute();
      $check->store_result();

      if ($check->num_rows > 0) {
        $message = "Email already registered.";
      } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        if ($stmt->execute()) {
          $message = "Registration successful. Please login.";
        } else {
          $message = "Registration failed. Please try again.";
        }
        $stmt->close();
      }
      $check->close();
    }

  } elseif ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (!$email || !$password || !$role) {
      $message = "Please fill in all login fields.";
    } else {
      if ($role === 'admin') {
        // Hardcoded admin credentials
        $admin_email = 'sulav@gmail.com';
        $admin_password_hash = '$2y$10$2PXLtbcEth2mCGURGWFpi.LUSJW9w0GA2vkaZBakVU1elurMc4A9K'; // hashed 'sulav1@123'

        if ($email === $admin_email && password_verify($password, $admin_password_hash)) {
          $_SESSION['username'] = 'Admin';
          $_SESSION['role'] = 'admin';
          header("Location: admin_panel.php");
          exit();
        } else {
          $message = "Invalid admin credentials.";
        }

      } elseif ($role === 'user') {
        $stmt = $conn->prepare("SELECT name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
          $row = $res->fetch_assoc();
          if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['name'];
            $_SESSION['role'] = 'user';
            header("Location: home.php");
            exit();
          } else {
            $message = "Invalid password.";
          }
        } else {
          $message = "Email not found.";
        }
        $stmt->close();
      } else {
        $message = "Invalid role selected.";
      }
    }
  }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Apple Store Nepal – Login/Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="style.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
  <div class="container py-5 d-flex justify-content-center align-items-center min-vh-100">
    <div class="card p-4 w-100" style="max-width: 500px;">
      <h2 class="text-center mb-4">🍏 Apple Store Nepal</h2>

      <?php if ($message): ?>
        <div class="alert alert-warning text-center"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <ul class="nav nav-tabs mb-3" id="tabContent">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#loginTab">Login</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#registerTab">Register</a></li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane fade show active" id="loginTab">
          <form method="POST" action="">
            <input type="hidden" name="action" value="login" />
            <div class="mb-3">
              <input type="email" name="email" class="form-control" placeholder="Email Address" required />
            </div>
            <div class="mb-3">
              <input type="password" name="password" class="form-control" placeholder="Password" required />
            </div>
            <div class="mb-3">
              <select name="role" class="form-control" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
              </select>
            </div>
            <button type="submit" class="btn btn-dark w-100">Login</button>
          </form>
        </div>

        <div class="tab-pane fade" id="registerTab">
          <form method="POST" action="">
            <input type="hidden" name="action" value="register" />
            <div class="mb-3">
              <input type="text" name="name" class="form-control" placeholder="Full Name" required />
            </div>
            <div class="mb-3">
              <input type="email" name="email" class="form-control" placeholder="Email Address" required />
            </div>
            <div class="mb-3">
              <input type="password" name="password" class="form-control" placeholder="Password" required />
            </div>
            <button type="submit" class="btn btn-dark w-100">Register</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>