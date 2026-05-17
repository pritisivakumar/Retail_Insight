<?php
include 'db.php';

$total_feedback_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM feedback");
$total_feedback_data = mysqli_fetch_assoc($total_feedback_query);
$total_feedback = $total_feedback_data['total'];

$total_sales_query = mysqli_query($conn, "SELECT SUM(purchase_amount) AS sales FROM feedback");
$total_sales_data = mysqli_fetch_assoc($total_sales_query);
$total_sales = $total_sales_data['sales'];

$avg_rating_query = mysqli_query($conn, "SELECT AVG(rating) AS avg_rating FROM feedback");
$avg_rating_data = mysqli_fetch_assoc($avg_rating_query);
$avg_rating = $avg_rating_data['avg_rating'];

$search = "";

if(isset($_GET['search'])) {
    $search = $_GET['search'];

    $feedback_data = mysqli_query($conn, "SELECT users.name, feedback.product_name, feedback.category, feedback.purchase_amount, feedback.rating, feedback.comments
    FROM feedback
    JOIN users ON feedback.user_id = users.id
    WHERE feedback.product_name LIKE '%$search%'");
} else {
    $feedback_data = mysqli_query($conn, "SELECT users.name, feedback.product_name, feedback.category, feedback.purchase_amount, feedback.rating, feedback.comments
    FROM feedback
    JOIN users ON feedback.user_id = users.id");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Retail Insight</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Admin Dashboard</h2>
    <div class="nav-links">
        <a href="submit_feedback.php"></a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="hero">
    <h1>Retail Business Insights</h1>
   <form method="GET">
    <input type="text" name="search" placeholder="Search Product Name" value="<?php echo $search; ?>">
    <button type="submit" class="btn">Search</button>
</form>
<br>

    <h3>Total Feedback Entries: <?php echo $total_feedback; ?></h3>
    <h3>Total Sales: ₹<?php echo $total_sales; ?></h3>
    <h3>Average Rating: <?php echo round($avg_rating, 1); ?>/5</h3>

    <br><br>

    <table>
        <tr>
            <th>Customer</th>
            <th>Product</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Rating</th>
            <th>Comments</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($feedback_data)) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['purchase_amount']; ?></td>
            <td><?php echo $row['rating']; ?></td>
            <td><?php echo $row['comments']; ?></td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>