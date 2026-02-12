<?php
session_start();
require_once "config.php";

// Initialize cart
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// Add to cart
if(isset($_GET['add'])){
    $id = intval($_GET['add']);

    $stmt = mysqli_prepare($link, "SELECT id, name, price, image FROM products WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if($product = mysqli_fetch_assoc($result)){
        if(isset($_SESSION['cart'][$id])){
            $_SESSION['cart'][$id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$id] = [
                "name" => $product['name'],
                "price" => $product['price'],
                "image" => $product['image'],
                "quantity" => 1
            ];
        }
    }

    header("Location: shop.php");
    exit();
}

// Count cart items
$cart_count = 0;
foreach($_SESSION['cart'] as $item){
    $cart_count += $item['quantity'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pharmacy Shop</title>
<link rel="stylesheet" href="shop.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h2>💊Pharmacy</h2>
    <div class="nav-links">
        <a href="welcome.php">Home</a>
        <a href="history.php">Order History</a>
        <a href="cart.php">Cart (<?php echo $cart_count; ?>)</a>
    </div>
</div>

<div class="header">
    <h1>Pharmacy Shop</h1>
    <p>Select your medicines and buy easily</p>
</div>

<div class="container">

<?php
$result = mysqli_query($link, "SELECT * FROM products");

while($row = mysqli_fetch_assoc($result)){
?>

    <div class="product">
        <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="">
        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        <p class="price">₹ <?php echo htmlspecialchars($row['price']); ?></p>

        <div class="buttons">
            <a href="shop.php?add=<?php echo $row['id']; ?>" class="cart-btn">Add to Cart</a>
            <a href="buy.php?id=<?php echo $row['id']; ?>" class="buy-btn">Buy Now</a>
            <a href="predetails.php?id=<?php echo $row['id']; ?>" class="details-btn">View Details</a>
        </div>
    </div>

<?php } ?>

</div>

</body>
</html>
