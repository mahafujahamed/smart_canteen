<?php
session_start();
include('../includes/db.php');
include('../includes/header.php');
?>

<h1>Our Menu</h1>

<div class="food-container">
<?php
$menu_result = mysqli_query($conn,"SELECT * FROM menu ORDER BY id DESC");
while($f = mysqli_fetch_assoc($menu_result)):

    // Calculate discounted price
    $discountedPrice = $f['price'];
    if(!empty($f['discount_percent']) && $f['discount_percent']>0){
        $discountedPrice = $f['price'] - ($f['price']*$f['discount_percent']/100);
    }

    // Get review count
    $food_id = $f['id'];
    $rev_res = mysqli_query($conn,"SELECT COUNT(*) AS total_reviews FROM reviews WHERE food_id='$food_id'");
    $rev_data = mysqli_fetch_assoc($rev_res);
    $review_count = $rev_data['total_reviews'];

    // Get rating from menu table
    $avg_rating = (int)$f['rating'];
?>
    <div class="food-item">
        <div style="position:relative;">
            <img src="<?php echo '../admin/uploads/'.$f['image']; ?>" 
                 alt="<?php echo htmlspecialchars($f['name']); ?>" style="width:100%;height:150px;object-fit:cover;border-radius:10px;">
            <?php if(!empty($f['discount_percent']) && $f['discount_percent']>0): ?>
                <div class="discount-badge"><?php echo $f['discount_percent']; ?>% OFF</div>
            <?php endif; ?>
        </div>
        <h3><?php echo htmlspecialchars($f['name']); ?></h3>
        <p><?php echo htmlspecialchars($f['description']); ?></p>

        <?php if(!empty($f['discount_percent']) && $f['discount_percent']>0): ?>
            <p style="text-decoration:line-through;color:#999;">$<?php echo number_format($f['price'],2); ?></p>
            <p style="color:#ff5e57;font-weight:bold;">$<?php echo number_format($discountedPrice,2); ?></p>
        <?php else: ?>
            <p style="color:#ff5e57;font-weight:bold;">$<?php echo number_format($f['price'],2); ?></p>
        <?php endif; ?>

        <!-- Rating stars -->
        <div class="rating">
            <?php for($i=1;$i<=5;$i++): ?>
                <?php if($i <= $avg_rating): ?>
                    <span style="color:#ffcc00;">&#9733;</span>
                <?php else: ?>
                    <span style="color:#ccc;">&#9733;</span>
                <?php endif; ?>
            <?php endfor; ?>
            <span style="font-size:12px;color:#555;">(<?php echo $review_count; ?> reviews)</span>
        </div>

        <form method="post" action="cart.php">
            <input type="hidden" name="id" value="<?php echo $f['id']; ?>">
            <input type="submit" value="Add to Cart">
        </form>
    </div>
<?php endwhile; ?>
</div>

<?php include('../includes/footer.php'); ?>
