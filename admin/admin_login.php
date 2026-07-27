<?php
include 'connect.php';
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = ($_POST['password']); // hashed

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login | Pynshai Little Store</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>
  <header>
        <div class="header-container">
            <div class="header-content">
              
                <nav>
                    <a href="../homepage.php">Home</a>
                </nav>
            </div>
        </div>
    </header>
  <div class="login-container">
    <h2>Admin Login</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
      <label>Username:</label>
      <input type="text" name="username" required><br>

      <label>Password:</label>
      <input type="password" name="password" required><br>

      <button type="submit" name="login">Login</button>
    </form>
  </div>
</body>
</html>