<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tech Blog</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      margin: 0;
      padding: 0;
    }

    header {
      background: #333;
      color: white;
      padding: 20px;
      text-align: center;
    }

    nav {
      background: #eee;
      padding: 10px;
      text-align: center;
    }

    nav a {
      margin: 0 10px;
      text-decoration: none;
      color: #007bff;
      font-weight: bold;
    }

    .container {
      max-width: 800px;
      margin: auto;
      padding: 20px;
    }

    .post {
      background: white;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .post h2 {
      margin-top: 0;
    }

    .post small {
      color: #666;
    }

    .actions {
      margin-top: 10px;
    }

    .actions a {
      margin-right: 10px;
      color: #dc3545;
      text-decoration: none;
    }

    @media (max-width: 600px) {
      .container {
        padding: 10px;
      }

      nav a {
        display: block;
        margin: 5px 0;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1> My Tech Blog</h1>
  </header>

  <nav>
    <?php if (isset($_SESSION["user_id"])): ?>
      <a href="create.php">➕ New Post</a>
      <a href="logout.php">🚪 Logout</a>
    <?php else: ?>
      <a href="login.php"> Login</a>
    <?php endif; ?>
  </nav>

  <div class="container">
    <?php include "db.php"; ?>
    <?php 
      $result = $conn->query("
        SELECT posts.*, users.username AS author 
        FROM posts 
        JOIN users ON posts.user_id = users.id 
        ORDER BY posts.created_at DESC
      ");
      while ($row = $result->fetch_assoc()) {
        echo "<div class='post'>";
        echo "<h2>" . htmlspecialchars($row['title']) . "</h2>";
        echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
        echo "<small>Posted by " . htmlspecialchars($row['author']) . " on " . $row['created_at'] . "</small>";
        echo "<div class='actions'>";
        echo "<a href='edit.php?id=" . $row['id'] . "'> Edit</a>";
        echo "<a href='delete.php?id=" . $row['id'] . "' onclick=\"return confirm('Are you sure?')\">🗑️ Delete</a>";
        echo "</div>";
        echo "</div>";
      }
    ?>
  </div>

</body>
</html>
