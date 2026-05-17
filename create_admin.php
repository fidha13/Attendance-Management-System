<?php
include("includes/config.php");

// Change these details as you like
$name = "Admin Teacher";
$email = "admin@example.com";
$password = "12345"; // your chosen password

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert into database
$sql = "INSERT INTO teachers (name, email, password) VALUES ('$name', '$email', '$hashedPassword')";

if (mysqli_query($conn, $sql)) {
    echo "Admin user created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
