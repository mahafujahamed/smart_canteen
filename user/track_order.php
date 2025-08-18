<?php
session_start();
include('../includes/header.php');
include('../includes/db.php');

if (!isset($_SESSION['last_order_id'])) {
    echo "<p style='text-align:center;'>No recent order. <a href='index.php'>Go to menu</a></p>";
    include('../includes/footer.php');
    exit();
}

$order_id = (int) $_SESSION['last_order_id'];
$order_res = mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id");
$order = mysqli_fetch_assoc($order_res);

if (!$order) {
    echo "<p style='text-align:center;color:red;'>Order not found.</p>";
    include('../includes/footer.php');
    exit();
}

// Steps for order tracker
$steps = ['Pending', 'Confirmed', 'Ready', 'Completed'];

// Fetch ordered items from order_items table
$items_res = mysqli_query($conn, "SELECT oi.*, m.name, m.price, m.image, m.discount_percent 
                                 FROM order_items oi 
                                 JOIN menu m ON oi.food_id = m.id 
                                 WHERE oi.order_id=$order_id");

$food_items = [];
$total = 0;
while ($row = mysqli_fetch_assoc($items_res)) {
    $price = $row['price'];
    if (!empty($row['discount_percent'])) {
        $price -= ($price * $row['discount_percent'] / 100);
    }
    $row['line_total'] = $price * $row['quantity'];
    $total += $row['line_total'];
    $food_items[] = $row;
}

// Handle review submission
if (isset($_POST['submit_review'])) {
    $fid = (int)$_POST['food_id'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review']);
    $customer_name = mysqli_real_escape_string($conn, $order['customer_name']);

    // Check if food exists in menu
    $check = mysqli_query($conn, "SELECT id FROM menu WHERE id=$fid LIMIT 1");
    if (mysqli_num_rows($check) > 0) {
        // Prevent duplicate review for same order & food
        $dup = mysqli_query($conn, "SELECT id FROM reviews WHERE order_id=$order_id AND food_id=$fid LIMIT 1");
        if (mysqli_num_rows($dup) == 0) {
            mysqli_query(
                $conn,
                "INSERT INTO reviews (order_id, customer_name, food_id, review_text, created_at) 
                 VALUES ($order_id, '$customer_name', $fid, '$review_text', NOW())"
            );
            echo "<p style='color:green;text-align:center;'>Review submitted successfully!</p>";
        } else {
            echo "<p style='color:orange;text-align:center;'>You already reviewed this item.</p>";
        }
    } else {
        echo "<p style='color:red;text-align:center;'>Invalid food item.</p>";
    }
}
?>

<div class="container">
    <h2>Track Your Order</h2>

    <div class="order-info">
        <p><b>Order ID:</b> <?php echo $order['id']; ?></p>
        <p><b>Customer:</b> <?php echo htmlspecialchars($order['customer_name']); ?></p>
        <p><b>Pickup Time:</b> <?php echo htmlspecialchars($order['pickup_time']); ?></p>
        <p><b>Payment Method:</b> <?php echo htmlspecialchars($order['payment_method']); ?></p>
    </div>

    <h3>Ordered Items</h3>
    <div class="food-list">
        <?php if (!empty($food_items)): ?>
            <?php foreach ($food_items as $food): ?>
                <div class="food-item" style="margin-bottom:15px;">
                    <img src="../admin/uploads/<?php echo htmlspecialchars($food['image']); ?>" alt="" style="width:60px;height:60px;">
                    <span><?php echo htmlspecialchars($food['name']); ?></span> - 
                    <span>Qty: <?php echo $food['quantity']; ?></span> - 
                    <span>$<?php echo number_format($food['line_total'], 2); ?></span>

                    <!-- Show existing reviews for this food -->
                    <?php
                    $rev_res = mysqli_query($conn, "SELECT * FROM reviews WHERE order_id=$order_id AND food_id=".(int)$food['food_id']);
                    if (mysqli_num_rows($rev_res) > 0) {
                        while ($rev = mysqli_fetch_assoc($rev_res)) {
                            echo "<div style='margin-top:5px;padding:5px 10px;background:#f9f9f9;border-radius:5px;'>
                                    <b>Review:</b> ".htmlspecialchars($rev['review_text'])."
                                    <br><small style='color:#777;'>".$rev['created_at']."</small>
                                  </div>";
                        }
                    }
                    ?>

                    <!-- Review form (only if completed & not reviewed yet) -->
                    <?php if ($order['status'] === 'Completed' && mysqli_num_rows($rev_res) == 0): ?>
                        <form method="POST" style="margin-top:10px;">
                            <input type="hidden" name="food_id" value="<?php echo (int)$food['food_id']; ?>">
                            <textarea name="review" rows="2" placeholder="Write your review..." required></textarea><br>
                            <input type="submit" name="submit_review" value="Submit Review">
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <p><b>Total Paid:</b> $<?php echo number_format($total, 2); ?></p>
        <?php else: ?>
            <p>No items found in this order.</p>
        <?php endif; ?>
    </div>

    <h3>Order Status</h3>
    <div class="order-tracker">
        <?php foreach ($steps as $step): ?>
            <div class="step <?php echo (array_search($step, $steps) <= array_search($order['status'], $steps)) ? 'done' : ''; ?>">
                <?php echo $step; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
