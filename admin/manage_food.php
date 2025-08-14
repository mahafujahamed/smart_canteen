<?php
session_start();
include('../includes/db.php');
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

// Delete Food
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $query = "DELETE FROM food WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: manage_food.php");
}

// Fetch all foods
$result = mysqli_query($conn, "SELECT * FROM food");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Food Items</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Manage Food Items</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><img src="uploads/<?php echo $row['image']; ?>" width="80"></td>
            <td>
                <a href="manage_food.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this item?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
