<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// Increase quantity
if(isset($_GET['increase'])){
    $id = $_GET['increase'];
    $_SESSION['cart'][$id]['quantity'] += 1;
}

// Decrease quantity
if(isset($_GET['decrease'])){
    $id = $_GET['decrease'];
    if($_SESSION['cart'][$id]['quantity'] > 1){
        $_SESSION['cart'][$id]['quantity'] -= 1;
    }
}

// Remove item
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>
<link rel="stylesheet" href="cart.css">
</head>
<body>

<h2 class="title">🛒 Your Shopping Cart</h2>

<div class="cart-container">

<?php if(empty($_SESSION['cart'])){ ?>
    <p class="empty">Your cart is empty.</p>
<?php } else { ?>

<?php foreach($_SESSION['cart'] as $id => $item){ 
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
?>

<div class="cart-item">
    <img src="images/<?php echo $item['image']; ?>" alt="">
    
    <div class="details">
        <h3><?php echo $item['name']; ?></h3>
        <p>Price: ₹ <?php echo $item['price']; ?></p>
        <p>Subtotal: ₹ <?php echo $subtotal; ?></p>

        <div class="qty">
            <a href="cart.php?decrease=<?php echo $id; ?>">➖</a>
            <span><?php echo $item['quantity']; ?></span>
            <a href="cart.php?increase=<?php echo $id; ?>">➕</a>
        </div>

        <a href="cart.php?remove=<?php echo $id; ?>" class="remove">Remove</a>
    </div>
</div>

<?php } ?>

<div class="total-box">
    <h3>Total: ₹ <?php echo $total; ?></h3>
    <a href="checkout.php" class="checkout">Proceed to Buy</a>
</div>

<?php } ?>

<a href="shop.php" class="back">Continue Shopping</a>

</div>
 <footer class="footer">
    <div class="footer-container">
    <link rel="stylesheet" href="footer.css">
        <div class="footer-grid">

            <div class="footer-col">
                <h4>💊 Pharmacy</h4>
                <p>Your trusted online pharmacy store. Quality medicines at affordable prices.</p>
            </div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="welcome.php">Home</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="cart.php">Cart</a></li>
                    <li><a href="history.php">Order History</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Customer Support</h4>
                <ul>
                    <li>Email: support@pharmacy.com</li>
                    <li>Phone: +91 9876543210</li>
                    <li>Available: 24/7</li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <span>Facebook</span>
                    <span>Instagram</span>
                    <span>LinkedIn</span>
                    <span>YouTube</span>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            © <?php echo date("Y"); ?> Pharmacy System. All Rights Reserved.
        </div>

    </div>
</footer>
</body>
</html>
