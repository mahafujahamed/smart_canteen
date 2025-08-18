<?php
session_start();
include('../includes/db.php');   
include('../includes/header.php');

// Remove item from cart
if(isset($_POST['remove'])){
    $remove_id = $_POST['remove_id'];
    if(($key = array_search($remove_id, $_SESSION['cart'])) !== false) {
        unset($_SESSION['cart'][$key]);
    }
}

// Add item to cart
if(isset($_POST['id'])){
    $id = $_POST['id'];
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    $_SESSION['cart'][] = $id;
}

// Place order
if(isset($_POST['place_order'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $pickup_time = $_POST['pickup_time'];
    $payment_method = $_POST['payment_method'];

    // calculate total price
    $total_price = 0;
    $cart_items = [];
    if(isset($_SESSION['cart']) && count($_SESSION['cart'])>0){
        $ids = implode(",", $_SESSION['cart']);
        $result = mysqli_query($conn,"SELECT * FROM menu WHERE id IN ($ids)");
        while($row = mysqli_fetch_assoc($result)){
            $discountedPrice = $row['price'];
            if(!empty($row['discount_percent']) && $row['discount_percent']>0){
                $discountedPrice = $row['price'] - ($row['price']*$row['discount_percent']/100);
            }
            $total_price += $discountedPrice;
            $cart_items[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'price' => $discountedPrice
            ];
        }
    }

    // Insert order (without food_id now)
    $query = "INSERT INTO orders (customer_name, customer_email, customer_phone, pickup_time, payment_method, total_price, status, order_date)
        VALUES ('$name','$email','$phone','$pickup_time','$payment_method',$total_price,'Pending',NOW())";

    if(mysqli_query($conn,$query)){
        $order_id = mysqli_insert_id($conn);

        // Insert each cart item into order_items table
        foreach($cart_items as $item){
            $food_id = $item['id'];
            $price = $item['price'];
            mysqli_query($conn,"INSERT INTO order_items (order_id, food_id, quantity, price) 
                VALUES ($order_id,$food_id,1,$price)");
        }

        // ✅ Save order ID for tracking
        $_SESSION['last_order_id'] = $order_id;

        // Empty cart
        $_SESSION['cart'] = [];

        echo "<script>alert('Order placed successfully!'); window.location='track_order.php';</script>";
        exit();
    } else {
        echo "<p style='color:red;text-align:center;'>Order failed. Please try again.</p>";
    }
}

// Fetch cart items for display
$cart_items = [];
$total_price = 0;
if(isset($_SESSION['cart']) && count($_SESSION['cart'])>0){
    $ids = implode(",", $_SESSION['cart']);
    $result = mysqli_query($conn,"SELECT * FROM menu WHERE id IN ($ids)");
    while($row = mysqli_fetch_assoc($result)){
        $discountedPrice = $row['price'];
        if(!empty($row['discount_percent']) && $row['discount_percent']>0){
            $discountedPrice = $row['price'] - ($row['price']*$row['discount_percent']/100);
        }
        $cart_items[] = $row;
        $total_price += $discountedPrice;
    }
}
?>

<h1>Your Cart</h1>
<div class="cart-container">
<?php if(count($cart_items)>0): ?>
<table>
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Action</th>
</tr>
<?php foreach($cart_items as $item): 
    $discountedPrice = $item['price'];
    if(!empty($item['discount_percent']) && $item['discount_percent']>0){
        $discountedPrice = $item['price'] - ($item['price']*$item['discount_percent']/100);
    }
?>
<tr>
    <td><img src="<?php echo '../admin/uploads/'.$item['image']; ?>" alt="" style="width:60px;"></td>
    <td><?php echo htmlspecialchars($item['name']); ?></td>
    <td>
        <?php if($item['discount_percent']>0): ?>
            <span style="text-decoration:line-through;color:#999;">$<?php echo number_format($item['price'],2); ?></span>
            <span style="color:#ff5e57;font-weight:bold;">$<?php echo number_format($discountedPrice,2); ?></span>
        <?php else: ?>
            $<?php echo number_format($item['price'],2); ?>
        <?php endif; ?>
    </td>
    <td>
        <form method="POST" style="margin:0;">
            <input type="hidden" name="remove_id" value="<?php echo $item['id']; ?>">
            <button type="submit" name="remove" class="remove-btn">Remove</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
<tr>
    <td colspan="2"><b>Total</b></td>
    <td colspan="2">$<?php echo number_format($total_price,2); ?></td>
</tr>
</table>
</div>

<!-- Order Form -->
<form method="POST" class="order-form">
    <h2>Place Your Order</h2>
    <label for="name">Your Name</label>
    <input type="text" name="name" id="name" placeholder="Enter your full name" required>

    <label for="phone">Phone Number</label>
    <input type="tel" name="phone" id="phone" placeholder="Enter your phone number" required>

    <label for="email">Email Address</label>
    <input type="email" name="email" id="email" placeholder="Enter your email" required>

    <label for="pickup_time">Pick-up Time</label>
    <input type="time" name="pickup_time" id="pickup_time" required>

    <label for="payment_method">Payment Method</label>
    <select name="payment_method" id="payment_method" required>
        <option value="">-- Select Payment Method --</option>
        <option value="Cash on Delivery">Cash on Delivery</option>
        <option value="Online Payment">Online Payment</option>
    </select>

    <button type="submit" name="place_order">Place Order</button>
</form>

<?php else: ?>
<p style="text-align:center;">No items in cart. <a href="index.php">Go back to menu</a></p>
<?php endif; ?>

<?php include('../includes/footer.php'); ?> 
