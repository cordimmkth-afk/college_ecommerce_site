<?php
include 'connect.php';

$username = "Pynshai"; // custom username
$password = password_hash("pynshai_little_store", PASSWORD_DEFAULT); // your chosen password

$sql = "INSERT INTO admin (username, password) VALUES ('$username', '$password')";
if (mysqli_query($conn, $sql)) {
    echo "Admin user created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>