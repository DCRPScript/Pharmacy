<?php
require_once 'config.php';

if (!isset($_POST['razorpay_payment_id'])) {
    die("Payment Failed");
}

$attributes = [
    'razorpay_order_id' => $_POST['razorpay_order_id'],
    'razorpay_payment_id' => $_POST['razorpay_payment_id'],
    'razorpay_signature' => $_POST['razorpay_signature']
];

try {
    $api->utility->verifyPaymentSignature($attributes);

    // ✅ Payment is verified
    // Here you should:
    // 1. Save payment in database
    // 2. Mark order as paid
    // 3. Clear cart session

    unset($_SESSION['total_amount']);
    unset($_SESSION['razorpay_order_id']);

    header("Location: payment_success.php");
    exit();

} catch (Exception $e) {

    // ❌ Signature verification failed
    header("Location: payment_failed.php");
    exit();
}
?>
