<?php
session_start();
require_once 'config.php';
require('razorpay-php/Razorpay.php');

use Razorpay\Api\Api;

$keyId = "rzp_test_SFLDcjiFFEth0X";
$keySecret = "H2gg8bn5tOBpz2I2P6v3k1xh";

$api = new Api($keyId, $keySecret);

$total = $_SESSION['total_amount'] * 100; // Razorpay uses paisa

$orderData = [
    'receipt'  => "order_" . rand(1000,9999),
    'amount'   => (int) $total,
    'currency' => 'INR'
];


$razorpayOrder = $api->order->create($orderData);

$_SESSION['razorpay_order_id'] = $razorpayOrder['id'];
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>

<button id="pay-btn">Pay Now</button>

<script>
var options = {
    "key": "<?php echo $keyId; ?>",
    "amount": "<?php echo $total; ?>",
    "currency": "INR",
    "name": "DPS Pharmacy",
    "order_id": "<?php echo $razorpayOrder['id']; ?>",
    "handler": function (response){
        window.location = "payment_success.php?payment_id=" + response.razorpay_payment_id;
    }
};

var rzp = new Razorpay(options);
document.getElementById('pay-btn').onclick = function(e){
    rzp.open();
    e.preventDefault();
}
</script>

</body>
</html>
