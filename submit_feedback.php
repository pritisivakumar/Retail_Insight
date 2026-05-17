<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

if(isset($_POST['submit_feedback'])) {
    $user_id = $_SESSION['user_id'];
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $purchase_amount = $_POST['purchase_amount'];
    $rating = $_POST['rating'];
    $comments = $_POST['comments'];

    $sql = "INSERT INTO feedback (user_id, product_name, category, purchase_amount, rating, comments)
            VALUES ('$user_id', '$product_name', '$category', '$purchase_amount', '$rating', '$comments')";

    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Feedback Submitted Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Feedback - Retail Insight</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="hero">
    <h1>Submit Customer Feedback</h1>

    <form method="POST">
        <input type="text" name="product_name" placeholder="Product Name" required><br><br>

        <input type="text" name="category" placeholder="Category" required><br><br>

        <input type="number" step="0.01" name="purchase_amount" placeholder="Purchase Amount" required><br><br>

        <input type="number" name="rating" min="1" max="5" placeholder="Rating (1-5)" required><br><br>

        <input type="text" name="comments" placeholder="Comments" required><br><br>

        <button type="submit" name="submit_feedback" class="btn">Submit Feedback</button>
    </form>

</div>

</body>
</html>