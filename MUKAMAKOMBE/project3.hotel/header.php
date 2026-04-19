<?php
// Get the current page filename for active link highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lake View Hotel - <?= $page_title ?? 'Welcome' ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
  <a href="index.php" class="logo">&#127969; Lake View Hotel</a>
  <ul class="nav-links">
    <li><a href="index.php"    class="<?= $current_page=='index.php'   ?'active':'' ?>">Home</a></li>
    <li><a href="about.php"    class="<?= $current_page=='about.php'   ?'active':'' ?>">About Us</a></li>
    <li><a href="menu.php"     class="<?= $current_page=='menu.php'    ?'active':'' ?>">Menu</a></li>
    <li><a href="order.php"    class="<?= $current_page=='order.php'   ?'active':'' ?>">Order</a></li>
    <li><a href="gallery.php"  class="<?= $current_page=='gallery.php' ?'active':'' ?>">Gallery</a></li>
    <li><a href="contact.php"  class="<?= $current_page=='contact.php' ?'active':'' ?>">Contact Us</a></li>
    <?php if (isset($_SESSION['admin_logged_in'])): ?>
      <li><a href="admin.php"  class="<?= $current_page=='admin.php'  ?'active':'' ?>">&#128274; Admin</a></li>
      <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
      <li><a href="login.php"  class="<?= $current_page=='login.php'  ?'active':'' ?>">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>