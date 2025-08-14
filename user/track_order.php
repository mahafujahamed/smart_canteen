<?php
include('../includes/header.php');
include('../includes/db.php');

if(!isset($_SESSION['last_order_id'])){
    echo "<p>No recent order. <a href='index.php'>Go to menu</a></p>";
    include('../includes/footer.php'); exit();
}

$order_id = $_SESSION['last_order_id'];
$order = mysqli_fetch_assoc(mysqli_query($conn,"SELECT o.*, f.name AS food_name FROM orders o LEFT JOIN food f ON o.food_id=f.id WHERE o.id=$order_id"));

$steps = ['Pending','Confirmed','Ready','Completed'];

// Handle review submission
if(isset($_POST['submit_review'])){
    $review_text = $_POST['review'];
    mysqli_query($conn,"INSERT INTO reviews (order_id, customer_name, food_id, review_text) VALUES ($order_id,'{$order['customer_name']}',{$order['food_id']},'$review_text')");
    echo "<p style='color:green;text-align:center;'>Review submitted. Thank you!</p>";
}
?>

<div class="container">
<h2>Track Your Order</h2>
<div class="order-info">
<p><b>Order ID:</b> <?php echo $order['id']; ?></p>
<p><b>Customer:</b> <?php echo $order['customer_name']; ?></p>
<p><b>Pickup Time:</b> <?php echo $order['pickup_time']; ?></p>
</div>

<h3>Ordered Item</h3>
<div class="food-item"><?php echo $order['food_name']; ?> - Qty: <?php echo $order['quantity']; ?> - $<?php echo number_format($order['total_price'],2); ?></div>

<h3>Order Status</h3>
<div class="order-tracker">
<?php foreach($steps as $step){ ?>
    <div class="step <?php echo (array_search($step,$steps) <= array_search($order['status'],$steps))?'done':''; ?>">
        <?php echo $step; ?>
    </div>
<?php } ?>
</div>

<?php if($order['status']=='Completed'){ ?>
<h3>Leave a Review</h3>
<form method="POST">
<textarea name="review" rows="4" placeholder="Write your review..." required></textarea><br>
<input type="submit" name="submit_review" value="Submit Review">
</form>
<?php } ?>
</div>

<?php include('../includes/footer.php'); ?>
