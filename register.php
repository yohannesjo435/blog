<?php
include "db.php";

// Only run once to insert your first user
$username = "admin";
$password = "pass123"; // Choose a strong password

// Hash the password securely
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insert into users table
$stmt = $conn->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $passwordHash);
$stmt->execute();

echo "✅ User inserted successfully!";
?>
