<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}

$userId = $_SESSION["user_id"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Post</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 600px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
      margin-top: 0;
      text-align: center;
    }

    a {
      display: inline-block;
      margin-bottom: 20px;
      text-decoration: none;
      color: #007bff;
      font-weight: bold;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 16px;
    }

    textarea {
      height: 150px;
      resize: vertical;
    }

    button {
      margin-top: 20px;
      width: 100%;
      padding: 12px;
      background: #28a745;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background: #218838;
    }

    .message {
      margin-top: 15px;
      text-align: center;
      font-weight: bold;
    }

    @media (max-width: 600px) {
      .container {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <a href="index.php">← Back to Home</a>
    <h2>📝 Create a New Post</h2>

    <form method="POST">
      <input type="text" name="title" placeholder="Post Title" required />
      <textarea name="content" placeholder="Write your content here..." required></textarea>
      <button type="submit">Publish</button>
    </form>

    <?php 
      if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $title = $_POST["title"];
        $content = $_POST["content"];

        if (!empty($title) && !empty($content)) {
          $stmt = $conn->prepare("INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
          $stmt->bind_param("ssi", $title, $content, $userId);
          $stmt->execute();
          echo "<div class='message'>✅ Post added! Redirecting...</div>";
          header("Refresh: 1; URL=index.php");
          exit();
        } else {
          echo "<div class='message' style='color:red;'>⚠️ Please fill in both fields.</div>";
        }
      }
    ?>
  </div>

</body>
</html>
