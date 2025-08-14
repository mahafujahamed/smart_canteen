<?php
session_start();
include('../includes/db.php');
if(!isset($_SESSION['admin'])){ header("Location:index.php"); exit(); }

if(isset($_POST['update'])){
    $id = $_POST['order_id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$id");
}

// Fetch orders with food name
$orders = mysqli_query($conn, "
    SELECT o.*, f.name AS food_name 
    FROM orders o 
    LEFT JOIN food f ON o.food_id=f.id
    ORDER BY o.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>All Orders</h2>
<table border="1">
<tr>
<th>ID</th>
<th>Customer</th>
<th>Food</th>
<th>Qty</th>
<th>Total</th>
<th>Pickup</th>
<th>Status</th>
<th>Action</th>
</tr>
<?php while($o = mysqli_fetch_assoc($orders)){ ?>
<tr>
<td><?php echo $o['id']; ?></td>
<td><?php echo $o['customer_name']; ?><br><?php echo $o['customer_phone']; ?><br><?php echo $o['customer_email']; ?></td>
<td><?php echo $o['food_name']; ?></td>
<td><?php echo $o['quantity']; ?></td>
<td>$<?php echo number_format($o['total_price'],2); ?></td>
<td><?php echo $o['pickup_time']; ?></td>
<td><?php echo $o['status']; ?></td>
<td>
<form method="POST">
<input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
<select name="status">
    <option <?php if($o['status']=='Pending') echo 'selected'; ?>>Pending</option>
    <option <?php if($o['status']=='Confirmed') echo 'selected'; ?>>Confirmed</option>
    <option <?php if($o['status']=='Ready') echo 'selected'; ?>>Ready</option>
    <option <?php if($o['status']=='Completed') echo 'selected'; ?>>Completed</option>
    <option <?php if($o['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
</select>
<input type="submit" name="update" value="Update">
</form>
</td>
</tr>
<?php } ?>
</table>
<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
