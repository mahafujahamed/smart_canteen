<?php
include('header.php'); // include admin header with nav
include('../includes/db.php');

// Stats
$total_orders = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM orders"))['total'];
$total_food = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM food"))['total'];
?>

<div class="container">
<h1>Admin Dashboard</h1>

<div class="stats">
<div class="stat-box"><h2><?php echo $total_orders;?></h2><p>Total Orders</p></div>
<div class="stat-box"><h2><?php echo $total_food;?></h2><p>Menu Items</p></div>
</div>

<div class="links">
<a href="add_food.php">Add Food</a>
<a href="manage_food.php">Manage Food</a>
<a href="manage_orders.php">Manage Orders</a>
<a href="manage_reviews.php">Manage Reviews</a>
<a href="logout.php">Logout</a>
</div>

<h3>Orders by Date</h3>
<table>
<tr><th>Date</th><th>Orders</th></tr>
<?php 
$orders_by_date = mysqli_query($conn,"SELECT DATE(pickup_time) as date, COUNT(*) as count FROM orders GROUP BY DATE(pickup_time) ORDER BY DATE(pickup_time) DESC");
while($row=mysqli_fetch_assoc($orders_by_date)){ ?>
<tr>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['count']; ?></td>
</tr>
<?php } ?>
</table>
</div>

<?php include('footer.php'); ?>
