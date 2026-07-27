<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>

  <!-- Header Section -->
  <header class="admin-header">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?> 🌷</h1>
    <p>Manage your store with love and sparkle ✨</p>
  </header>

  <!-- Dashboard Section -->
  <section class="dashboard">
    <div class="dashboard-box add-box">
      <h3>➕ Add Product</h3>
      <p>Add new jewelry or accessories to your shop collection.</p>
      <a href="add_product.php" class="btn">Go</a>
    </div>

    <div class="dashboard-box manage-box">
      <h3>🗂 Manage Products</h3>
      <p>View, update, or remove products in your store.</p>
      <a href="manage_products.php" class="btn">Go</a>
    </div>

    <div class="dashboard-box visitor-box">
      <h3>Visitor</h3>
      <p>View visitor counts and statistics.</p>
      <a href="admin_visitor_stats.php" class="btn">Go</a>
    </div>

    <div class="dashboard-box logout-box">
      <h3>🚪 Logout</h3>
      <p>End your admin session safely.</p>
      <a href="logout.php" class="btn logout">Logout</a>
    </div>
  </section>

</body>
</html>