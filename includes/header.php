<?php
// safe session start
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Smart Canteen</title>

  <!-- IMPORTANT: adjust the path below if your site folder name is different -->
  <!-- This uses an absolute path from http://localhost/ -->
  <link rel="stylesheet" href="/smart_canteen/user/style.css" />
  <script defer src="/smart_canteen/js/script.js"></script>
</head>
<body>
<header>
  <div class="header-inner" style="max-width:1100px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;padding:10px 20px;">
    <a href="/smart_canteen/user/index.php" style="text-decoration:none;color:#fff;font-size:20px;font-weight:600;">
      Smart Canteen
    </a>
    <nav>
      <a href="/smart_canteen/user/index.php">Menu</a>
      <a href="/smart_canteen/user/cart.php">Cart</a>
      <a href="/smart_canteen/user/track_order.php">Track Order</a>
      <a href="/smart_canteen/user/reviews.php">Reviews</a>
      <a href="/smart_canteen/user/logout.php">Logout</a>
    </nav>
  </div>
</header>
<main style="min-height:60vh;">
