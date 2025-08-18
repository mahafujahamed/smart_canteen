<?php
include('header.php');
include('../includes/db.php');

$reviews = mysqli_query($conn,"SELECT r.*, m.name AS food_name 
                               FROM reviews r 
                               LEFT JOIN menu m ON r.food_id=m.id 
                               ORDER BY r.created_at DESC");
?>
<div class="container">
<h2>All Reviews</h2>
<table border="1" cellpadding="6" cellspacing="0">
<tr>
    <th>Food</th>
    <th>Customer</th>
    <th>Review</th>
    <th>Date</th>
</tr>
<?php while($r = mysqli_fetch_assoc($reviews)) { ?>
<tr>
<td><?php echo htmlspecialchars($r['food_name']); ?></td>
<td><?php echo htmlspecialchars($r['customer_name']); ?></td>
<td><?php echo htmlspecialchars($r['review_text']); ?></td>
<td><?php echo $r['created_at']; ?></td>
</tr>
<?php } ?>
</table>
</div>
<?php include('footer.php'); ?>
