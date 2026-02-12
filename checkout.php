<?php
session_start();
require_once "config.php";

if(empty($_SESSION['cart'])){
    header("location: cart.php");
    exit;
}

$total = 0;

if(isset($_GET['type']) && $_GET['type'] == "buy" && isset($_SESSION['buy_now'])){

    $item = $_SESSION['buy_now'];
    $total = $item['price'] * $item['quantity'];

} else {

    foreach($_SESSION['cart'] as $item){

        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;

        // insert cart products

    }

}



if($_SERVER["REQUEST_METHOD"] == "POST"){

    $_SESSION['checkout'] = [
        "name" => $_POST['name'],
        "address" => $_POST['address'],
        "contact" => $_POST['contact'],
        "email" => $_POST['email'],
        "payment" => $_POST['payment']
    ];

    $_SESSION['total_amount'] = $total;

    header("location: payment.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link rel="stylesheet" href="checkout.css">
</head>
<body>

<div class="checkout-box">
<h2>🧾 Checkout Details</h2>

<form method="post">

<input type="text" name="name" placeholder="Full Name" required>
<textarea name="address" placeholder="Address" required></textarea>
<input type="text" name="contact" placeholder="Contact Number" required>
<input type="email" name="email" placeholder="Email" required>

<select name="payment" required>
    <option value="">Select Payment Method</option>
    <option value="Cash on Delivery">Cash on Delivery</option>
    <option value="UPI">UPI</option>
    <option value="Credit Card">Credit Card</option>
</select>

<h3>Total: ₹ <?php echo $total; ?></h3>

<button type="submit">Confirm Order</button>

</form>

<a href="cart.php">⬅ Back to Cart</a>

</div>

</body>
</html>