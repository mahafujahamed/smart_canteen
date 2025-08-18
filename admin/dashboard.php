<?php
include('header.php'); // include admin header with nav
include('../includes/db.php');

// Stats
$total_orders = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM orders"))['total'];
$total_food = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM menu"))['total'];
?>

<style>
.container {
    max-width: 1000px;
    margin: 30px auto;
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
}

.stats {
    display: flex;
    justify-content: space-around;
    margin-bottom: 30px;
}

.stat-box {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    flex: 1;
    margin: 0 10px;
    transition: 0.3s;
    border: 1px solid #ddd;
}
.stat-box:hover {
    background: #e9ecef;
}
.stat-box h2 {
    font-size: 28px;
    margin: 0;
    color: #007bff;
}
.stat-box p {
    margin: 5px 0 0;
    font-size: 16px;
    color: #555;
}

.links {
    display: flex;
    justify-content: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
}
.links a {
    background: #007bff;
    color: #fff;
    text-decoration: none;
    margin: 5px;
    padding: 10px 18px;
    border-radius: 8px;
    transition: 0.3s;
}
.links a:hover {
    background: #0056b3;
}

h3 {
    margin-bottom: 15px;
    color: #444;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
table th, table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}
table th {
    background: #007bff;
    color: #fff;
}
table tr:hover td {
    background: #f1f5ff;
}
</style>

<div class="container">
    <h1>📊 Admin Dashboard</h1>

    <div class="stats">
        <div class="stat-box">
            <h2><?php echo $total_orders;?></h2>
            <p>Total Orders</p>
        </div>
        <div class="stat-box">
            <h2><?php echo $total_food;?></h2>
            <p>Menu Items</p>
        </div>
    </div>

    <div class="links">
        <a href="add_food.php">➕ Add Food</a>
        <a href="manage_food.php">🍽 Manage Food</a>
        <a href="manage_orders.php">📦 Manage Orders</a>
        <a href="manage_reviews.php">⭐ Manage Reviews</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <h3>📅 Orders by Date</h3>
    <table>
        <tr><th>Date</th><th>Orders</th></tr>
        <?php 
        $orders_by_date = mysqli_query($conn,"SELECT DATE(order_date) as date, COUNT(*) as count FROM orders GROUP BY DATE(order_date) ORDER BY DATE(order_date) DESC");
        while($row=mysqli_fetch_assoc($orders_by_date)){ ?>
        <tr>
            <td><?php echo $row['date']; ?></td>
            <td><?php echo $row['count']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include('footer.php'); ?>
