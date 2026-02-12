<?php
/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'pharmacy');
 
/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
 
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;

define("RAZORPAY_KEY_ID", "YOUR_KEY_ID");
define("RAZORPAY_KEY_SECRET", "YOUR_SECRET_KEY");

$api = new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);
?>
