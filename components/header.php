<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./styles/header.css"/>
</head>
<body>
  <div class="header">
    <div class="header-title"><a href="index.php">Tech Blog</a></div>
    <div class="header-links">
      <?php if (isset($_SESSION["user_id"])): ?>
        <a href="create.php">New Post</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="signup.php">Sign Up</a>
      <?php endif; ?>
    </div>
  </div>
  
</body>
</html>
