<?php
include 'connect.php';
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['customer_name']);
    $email = trim($_POST['customer_email']);
    $phone = trim($_POST['customer_phone']);
    $address = trim($_POST['customer_address']);
    $password = trim($_POST['password']);

    // ===== EMAIL VALIDATION =====
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    }
    // ===== PHONE NUMBER VALIDATION =====
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "Please enter a valid 10-digit phone number.";
    } else {
        // Check if email exists
        $check = mysqli_query($conn, "SELECT * FROM customer WHERE customer_email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $message = "Email already registered. Please login.";
        } else {
        

            $query = "INSERT INTO customer (customer_name, customer_email, customer_phone, customer_address, password)
                      VALUES ('$name', '$email', '$phone', '$address', '$password')";

            if (mysqli_query($conn, $query)) {
                // Redirect to login page after successful registration
                header("Location: login.php?registered=1");
                exit();
            } else {
                $message = "Error: " . mysqli_error($conn);
            }
        }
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
        <h2>Register</h2>
        <?php if ($message != ""): ?>
        <div class="error" style="color:red;"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
        <input type="text" name="customer_name" placeholder="Full Name" required>

        <input type="email" name="customer_email" placeholder="Email" required>

        <!-- PHONE FIELD with 10-digit limit -->
        <input 
            type="text" 
            name="customer_phone" 
            id="customer_phone"
            placeholder="Phone Number" 
            required 
            maxlength="10"
            pattern="[0-9]{10}" 
            title="Enter a 10-digit phone number"
            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);"
        >

        <input type="text" name="customer_address" placeholder="Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Login</a></p>
        </div>

</body>
</html>
