<?php
session_start();
require_once "config.php";

if(!isset($_SESSION["username"])){
    header("location: login.php");
    exit();
}

$username = $_SESSION["username"];
?>

<!DOCTYPE html>
<html>
<head>
<title>Order History</title>
<link rel="stylesheet" href="history.css">
</head>
<body>

<h2 class="title">🧾 Your Order History</h2>

<div class="history-container">

<?php
$stmt = mysqli_prepare($link,
"SELECT order_id, total_amount, payment_method, order_date
 FROM orders
 WHERE username=?
 ORDER BY order_date DESC");

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) > 0){

while($order = mysqli_fetch_assoc($result)){
?>

<div class="order-box">

<h3>Order ID: #<?php echo $order['order_id']; ?></h3>
<p>Date: <?php echo $order['order_date']; ?></p>
<p>Payment: <?php echo $order['payment_method']; ?></p>

<div class="items">

<?php
$stmt2 = mysqli_prepare($link,
"SELECT product_name, quantity, subtotal
 FROM order_items
 WHERE order_id=?");

mysqli_stmt_bind_param($stmt2, "i", $order['order_id']);
mysqli_stmt_execute($stmt2);
$items = mysqli_stmt_get_result($stmt2);

while($item = mysqli_fetch_assoc($items)){
?>

<div class="item-row">
<span><?php echo $item['product_name']; ?></span>
<span>Qty: <?php echo $item['quantity']; ?></span>
<span>₹ <?php echo $item['subtotal']; ?></span>
</div>

<?php } ?>

</div>

<h4 class="total">Total: ₹ <?php echo $order['total_amount']; ?></h4>

</div>

<?php } 

} else {
echo "<p style='text-align:center;'>No orders found.</p>";
}
?>

</div>

<a href="shop.php" class="back-btn">⬅ Back to Shop</a>

</body>
</html>
