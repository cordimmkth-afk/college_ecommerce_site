<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch existing categories
$cat_result = mysqli_query($conn, "SELECT DISTINCT c_name FROM category");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pro_name = $_POST['pro_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $c_name = $_POST['c_name'];
    $description = $_POST['description'];
    $image = addslashes(file_get_contents($_FILES['pro_image']['tmp_name']));

    // Insert into product
    $sql = "INSERT INTO product (pro_name, price, quantity, pro_image)
            VALUES ('$pro_name', '$price', '$quantity', '$image')";
    if (mysqli_query($conn, $sql)) {
        $pro_id = mysqli_insert_id($conn);
        $cat_sql = "INSERT INTO category (c_name, description, pro_id)
                    VALUES ('$c_name', '$description', '$pro_id')";
        mysqli_query($conn, $cat_sql);
        $success = "✅ Product added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product | Pynshai Admin</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>
   <!-- Header -->
    <header>
        <div class="header-container">
            <div class="header-content">
                <nav>
                    <a href="admin_dashboard.php">Dashboard</a>
                    <a href="manage_products.php">Manage Products</a>
                    <a href="admin_visitor_stats.php">Visitors</a>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </nav>
            </div>
        </div>
    </header>

  <div class="form-container">
    <h2>Add New Product</h2>
    <?php
      if (!empty($success)) echo "<p class='success'>$success</p>";
      if (!empty($error)) echo "<p class='error'>$error</p>";
    ?>
    <form method="POST" enctype="multipart/form-data">
      <label>Product Name:</label>
      <input type="text" name="pro_name" required>

      <label>Price:</label>
      <input type="number" name="price" required>

      <label>Quantity:</label>
      <input type="number" name="quantity" required>

      <label>Category:</label>
      <select name="c_name" required>
        <option value="">-- Select Category --</option>
        <?php while ($row = mysqli_fetch_assoc($cat_result)){ 
          ?>
          <option value="<?php echo $row['c_name']; ?>"><?php echo $row['c_name']; ?></option>
        <?php }
        ?>
      </select>

      <label>Description:</label>
      <textarea name="description" rows="3" required></textarea>

      <label>Product Image:</label>
      <input type="file" name="pro_image" required>

      <button type="submit">Add Product</button>
    </form>
  </div>

</body>
</html>
