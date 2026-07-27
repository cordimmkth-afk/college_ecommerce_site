<?php
include 'connect.php';
session_start();

$error = "";

// Run code ONLY when customer clicks login
if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM customer WHERE customer_email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    // ------ VALID LOGIN ------
    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);
        $_SESSION['customer_id'] = $row['customer_id'];
        $_SESSION['customer_name'] = $row['customer_name'];
        $_SESSION['customer_email'] = $row['customer_email'];

        $customer_id = $row['customer_id'];

        // ⿡ TOTAL VISITS (always increase once PER LOGIN)
        mysqli_query($conn, "
            INSERT INTO visits (visit_time)
            VALUES (NOW())
        ");

        // ⿢ UNIQUE VISITORS (insert only if first time)
        $checkUnique = mysqli_query($conn, "
            SELECT id FROM unique_visits WHERE customer_id = '$customer_id'
        ");

        if (mysqli_num_rows($checkUnique) == 0) {

            mysqli_query($conn, "
                INSERT INTO unique_visits (first_visit, customer_id )
                VALUES (NOW(),'$customer_id')
            ");
        }

        header("Location: product_page.php");
        exit();
    }

    // ------ INVALID LOGIN ------
    else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>pyn_shai_little_store</title>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"> 
<link rel="stylesheet" href="customer.css">
</head>
<body>

<header>
    <div class="header-container">
        <div class="header-content">
            <nav>
                <a href="homepage.php">Home</a>
            </nav>
        </div>
    </div>
</header>

<div class="login-container">
  <h2>Login</h2>
  <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

  <form method="POST">
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
    <p>Don’t have an account? <a href="register.php">Register</a></p>
  </form>
</div>

</body>
</html>
