<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

$cust_name = $Age = $sex = $address = $Phone = $date = "";
$cust_name_err = $Age_err = $sex_err = $address_err = $Phone_err = $date_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $cust_name = trim($_POST["cust_name"]);
    $Age = trim($_POST["Age"]);
    $sex = trim($_POST["sex"]);
    $address = trim($_POST["address"]);
    $Phone = trim($_POST["Phone"]);
    $date = trim($_POST["date"]);

    if(empty($cust_name)) $cust_name_err = "Enter full name";
    if(empty($Age)) $Age_err = "Enter age";
    if(empty($sex)) $sex_err = "Select gender";
    if(empty($address)) $address_err = "Enter address";
    if(empty($Phone)) $Phone_err = "Enter phone";
    if(empty($date)) $date_err = "Select date";

    if(empty($cust_name_err) && empty($Age_err) && empty($sex_err) && empty($address_err) && empty($Phone_err) && empty($date_err)){

        $stmt = mysqli_prepare($link, "INSERT INTO prescription (cust_name, Age, sex, address, Phone, date) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sissss", $cust_name, $Age, $sex, $address, $Phone, $date);

        if(mysqli_stmt_execute($stmt)){
            $success = "Prescription Details Saved Successfully!";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Prescription Details</title>
<link rel="stylesheet" href="details.css">
</head>
<body>

<div class="form-container">
    <h2>💊 Prescription Details</h2>

    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

    <form method="post">

        <div class="input-group">
            <input type="text" name="cust_name" placeholder="Full Name" value="<?php echo $cust_name; ?>">
            <span><?php echo $cust_name_err; ?></span>
        </div>

        <div class="input-group">
            <input type="number" name="Age" placeholder="Age" value="<?php echo $Age; ?>">
            <span><?php echo $Age_err; ?></span>
        </div>

        <div class="input-group">
            <select name="sex">
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
            <span><?php echo $sex_err; ?></span>
        </div>

        <div class="input-group">
            <input type="text" name="address" placeholder="Address" value="<?php echo $address; ?>">
            <span><?php echo $address_err; ?></span>
        </div>

        <div class="input-group">
            <input type="text" name="Phone" placeholder="Phone Number" value="<?php echo $Phone; ?>">
            <span><?php echo $Phone_err; ?></span>
        </div>

        <div class="input-group">
            <input type="date" name="date" value="<?php echo $date; ?>">
            <span><?php echo $date_err; ?></span>
        </div>

        <button type="submit">Submit</button>

    </form>
</div>

<script src="details.js"></script>
</body>
</html>
