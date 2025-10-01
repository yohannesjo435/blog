<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}

$id = $_GET["id"] ?? null;
if (!$id) {
  echo "No post ID provided.";
  exit();
}

// Fetch post and check ownership
$stmt = $conn->prepare("SELECT title, content, user_id FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if (!$post) {
  echo "Post not found.";
  exit();
}

if ($post["user_id"] !== $_SESSION["user_id"]) {
  echo "⛔ You are not allowed to edit this post.";
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $newTitle = $_POST["title"];
  $newContent = $_POST["content"];

  $update = $conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
  $update->bind_param("ssi", $newTitle, $newContent, $id);
  $update->execute();

  header("Location: index.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Post</title>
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
      background: #ffc107;
      color: black;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background: #e0a800;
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
    <h2>✏️ Edit Your Post</h2>

    <form method="POST">
      <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required />
      <textarea name="content" required><?= htmlspecialchars($post['content']) ?></textarea>
      <button type="submit">Update Post</button>
    </form>
  </div>

</body>
</html>
