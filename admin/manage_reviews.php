<?php
include('header.php');
include('../includes/db.php');

$reviews = mysqli_query($conn,"SELECT r.*, f.name AS food_name FROM reviews r LEFT JOIN food f ON r.food_id=f.id ORDER BY r.created_at DESC");
?>

<div class="container">
<h2>All Reviews</h2>
<table>
<tr><th>Food</th><th>Customer</th><th>Review</th><th>Date</th></tr>
<?php while($r = mysqli_fetch_assoc($reviews)){ ?>
<tr>
<td><?php echo $r['food_name']; ?></td>
<td><?php echo $r['customer_name']; ?></td>
<td><?php echo $r['review_text']; ?></td>
<td><?php echo $r['created_at']; ?></td>
</tr>
<?php } ?>
</table>
</div>

<?php include('footer.php'); ?>
