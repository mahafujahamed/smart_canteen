<?php
session_start();
include('../includes/db.php');
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    // Move uploaded image
    if(!empty($image)){
        move_uploaded_file($tmp_name, "uploads/".$image);
    }

    // Insert into food table
    $query_food = "INSERT INTO food (name, description, price, image) 
                   VALUES ('$name','$desc','$price','$image')";
    mysqli_query($conn, $query_food);

    // Insert into menu table (with default discount=0, rating=0)
    $query_menu = "INSERT INTO menu (name, description, price, image, discount_percent, rating) 
                   VALUES ('$name','$desc','$price','$image', 0, 0)";
    mysqli_query($conn, $query_menu);

    $success = "Food item added successfully and available in menu!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Food</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Add Food Item</h2>
    <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Food Name" required><br>
        <textarea name="description" placeholder="Description"></textarea><br>
        <input type="number" step="0.01" name="price" placeholder="Price" required><br>
        <input type="file" name="image" required><br>
        <input type="submit" name="add" value="Add Food">
    </form>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
