<?php
session_start();
require('includes/db_connection.php');

// Check if the user is an admin
if ($_SESSION['role'] != 'admin') {
    header("Location: home.php"); // Redirect non-admins to homepage
    exit();
}

// Add Product functionality
if (isset($_POST['add_product'])) {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_description = $_POST['product_description'];

    $stmt = $conn->prepare("INSERT INTO products (name, price, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $product_name, $product_price, $product_description);
    if ($stmt->execute()) {
        echo "Product added successfully!";
    } else {
        echo "Error adding product.";
    }
}

// Remove Product functionality
if (isset($_GET['remove_user_id'])) {
    $user_id = $_GET['remove_user_id'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        echo "User removed successfully!";
    } else {
        echo "Error removing user.";
    }
}

// Update Role functionality
if (isset($_POST['update_role'])) {
    $user_id = $_POST['user_id'];
    $new_role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->bind_param("si", $new_role, $user_id);
    if ($stmt->execute()) {
        echo "User role updated successfully!";
    } else {
        echo "Error updating user role.";
    }
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $category = $_POST['category'];

    // Image upload
    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];
    $folder = "image/" . $image;

    if (move_uploaded_file($temp, $folder)) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, description, image, category) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsss", $name, $price, $desc, $folder, $category);

        if ($stmt->execute()) {
            echo "<script>alert('Product added successfully!'); window.location.href='admin_panel.php';</script>";
        } else {
            echo "Failed to insert product.";
        }
    } else {
        echo "Failed to upload image.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Apple Store Nepal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<form method="POST">
    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
    <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>
    <button type="submit" name="update_role" class="btn btn-warning">Update Role</button>
</form>


<div class="container mt-5">
    <h1>Admin Panel</h1>
    <h3>Manage Products</h3>

    <!-- Add Product Form -->
   <form method="POST" action="add_product.php" enctype="multipart/form-data">
  <input type="text" name="name" class="form-control mb-2" placeholder="Product Name" required>
  <input type="number" name="price" step="0.01" class="form-control mb-2" placeholder="Price" required>
  <textarea name="description" class="form-control mb-2" placeholder="Description" required></textarea>
  
  <select name="category" class="form-control mb-2" required>
    <option value="">Select Category</option>
    <option value="macbook">MacBook</option>
    <option value="iphone">iPhone</option>
    <option value="ipad">iPad</option>
    <option value="accessory">Accessory</option>
  </select>
  
  <input type="file" name="image" class="form-control mb-3" required>
  <button type="submit" name="submit" class="btn btn-dark w-100">Add Product</button>
</form>

    <h3 class="mt-5">Products List</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch all products
            $stmt = $conn->prepare("SELECT * FROM products");
            $stmt->execute();
            $result = $stmt->get_result();
            while ($product = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$product['name']}</td>";
                echo "<td>{$product['price']}</td>";
                echo "<td>{$product['description']}</td>";
                echo "<td><a href='admin_panel.php?remove_product_id={$product['id']}' class='btn btn-danger'>Remove</a></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <h3 class="mt-5">Manage Users</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch all users
            $stmt = $conn->prepare("SELECT * FROM users");
            $stmt->execute();
            $result = $stmt->get_result();
            while ($user = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$user['name']}</td>";
                echo "<td>{$user['email']}</td>";
                echo "<td>{$user['role']}</td>";
                echo "<td><a href='admin_panel.php?remove_user_id={$user['id']}' class='btn btn-danger'>Remove</a></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
