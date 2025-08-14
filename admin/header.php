<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location:index.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
<style>
header{background:#ff5e57;color:#fff;padding:15px;text-align:center;}
nav a{color:#fff;text-decoration:none;margin:0 15px;font-weight:bold;}
nav a:hover{text-decoration:underline;}
footer{background:#333;color:#fff;padding:15px;text-align:center;margin-top:30px;}
</style>
</head>
<body>
<header>
<h1>Admin Panel</h1>
<nav>
<a href="dashboard.php">Dashboard</a>
<a href="add_food.php">Add Food</a>
<a href="manage_food.php">Manage Food</a>
<a href="manage_orders.php">Manage Orders</a>
<a href="logout.php">Logout</a>
</nav>
</header>
<main>
