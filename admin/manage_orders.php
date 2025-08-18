<?php
session_start();
include('../includes/db.php');
if(!isset($_SESSION['admin'])){
    header("Location:index.php");
    exit();
}

// Handle status update
if(isset($_POST['update'])){
    $id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$id");
}

// Fetch all orders
$orders_res = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>All Orders</h2>
<table border="1" cellpadding="6" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Customer</th>
    <th>Ordered Items</th>
    <th>Total</th>
    <th>Pickup</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($o = mysqli_fetch_assoc($orders_res)): ?>
<tr>
    <td><?php echo $o['id']; ?></td>
    <td>
        <?php echo htmlspecialchars($o['customer_name']); ?><br>
        <?php echo htmlspecialchars($o['customer_phone']); ?><br>
        <?php echo htmlspecialchars($o['customer_email']); ?>
    </td>
    <td>
        <?php
        $items_res = mysqli_query($conn, "SELECT oi.*, m.name, m.price, m.discount_percent 
                                         FROM order_items oi 
                                         JOIN menu m ON oi.food_id = m.id 
                                         WHERE oi.order_id=".$o['id']);
        $total = 0;
        while($item = mysqli_fetch_assoc($items_res)){
            $price = $item['price'];
            if(!empty($item['discount_percent'])) $price -= ($price * $item['discount_percent']/100);
            $lineTotal = $price * $item['quantity'];
            $total += $lineTotal;
            echo htmlspecialchars($item['name']) . " (x".$item['quantity'].") - $".number_format($lineTotal,2)."<br>";
        }
        ?>
    </td>
    <td>$<?php echo number_format($total,2); ?></td>
    <td><?php echo htmlspecialchars($o['pickup_time']); ?></td>
    <td><?php echo htmlspecialchars($o['status']); ?></td>
    <td>
        <form method="POST">
            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
            <select name="status">
                <?php
                $statuses = ['Pending','Confirmed','Ready','Completed','Cancelled'];
                foreach($statuses as $s){
                    $sel = ($o['status']==$s) ? 'selected' : '';
                    echo "<option $sel>$s</option>";
                }
                ?>
            </select>
            <input type="submit" name="update" value="Update">
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>

<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
