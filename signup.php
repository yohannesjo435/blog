<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up</title>
  <style>
    .container {
      max-width: 400px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    input {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    button {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .error {
      color: red;
      margin-top: 10px;
    }
    .success {
      color: green;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  
<?php include "components/header.php"; ?>
<?php
session_start();
include "db.php";

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim($_POST["username"]);
  $password = $_POST["password"];

  // Basic validation
  if (strlen($username) < 3) {
    $errors[] = "Username must be at least 3 characters.";
  }
  if (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters.";
  }

  // Check if username exists
  $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
  $check->bind_param("s", $username);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    $errors[] = "Username is already taken.";
  }

  // If no errors, insert user
  if (empty($errors)) {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $conn->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
    $insert->bind_param("ss", $username, $passwordHash);
    $insert->execute();
    $success = "✅ Account created! You can now <a href='login.php'>log in</a>.";
  }
}
?>
  <div class="container">
    <h2>🔐 Create Your Account</h2>
    <?php
      foreach ($errors as $error) {
        echo "<div class='error'>⚠️ $error</div>";
      }
      if ($success) {
        echo "<div class='success'>$success</div>";
      }
    ?>
    <form method="POST">
      <input name="username" placeholder="Username" required>
      <input name="password" type="password" placeholder="Password" required>
      <button type="submit">Sign Up</button>
    </form>
  </div>
</body>
</html>
