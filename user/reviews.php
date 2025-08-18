<?php
include '../includes/header.php';
include '../includes/db.php';

$reviews = mysqli_query($conn,"SELECT r.*, m.name AS food_name 
                               FROM reviews r 
                               LEFT JOIN menu m ON r.food_id=m.id 
                               ORDER BY r.created_at DESC");
?>
<h2 style="text-align:center;margin-top:30px;">Customer Reviews</h2>
<div style="max-width:900px;margin:20px auto;">
<?php while($r = mysqli_fetch_assoc($reviews)) { ?>
<div style="background:#fff;padding:15px;margin:10px 0;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.1);">
    <p style="font-weight:bold;"><?php echo htmlspecialchars($r['customer_name']); ?> on <?php echo htmlspecialchars($r['food_name']); ?></p>
    <p><?php echo htmlspecialchars($r['review_text']); ?></p>
    <small style="color:#999;"><?php echo $r['created_at']; ?></small>
</div>
<?php } ?>
</div>
<?php include '../includes/footer.php'; ?>
