<?php
  session_start();
  include "db.php";
  
  if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
  }

  $id = $_GET["id"] ?? null;
  if (!$id){
    echo "No post Id Provided. ";
    exit();
  }

  //  Fetch post and check ownership
  $stmt = $conn->prepare("SELECT user_id FROM posts WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $post = $result->fetch_assoc();

  if (!$post) {
    echo "❌ Post not found.";
    exit();
  }

  if ($post["user_id"] !== $_SESSION["user_id"]) {
    echo "⛔ You are not allowed to delete this post.";
    exit();
  }

  $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
  $stmt ->bind_param("i", $id);
  $stmt->execute();

  header("Location: index.php");
  exit();

?>


