<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt Section</title>
    <link rel="stylesheet" href="receipts.css">
</head>
<body>

<div class="receipt-container">

    <div class="header">
        <h1>🧾 Pharmacy Receipts</h1>
        <a href="welcome.php" class="back-btn">⬅ Go Back</a>
    </div>

    <?php
    $sql = "SELECT * FROM receipts";
    $res = mysqli_query($link, $sql);

    if($res && mysqli_num_rows($res) > 0){
    ?>

    <div class="table-wrapper">
        <table>
            <tr>
                <th>Receipt No</th>
                <th>Prescription ID</th>
                <th>Drug</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Date</th>
                <th>Doctor</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($res)){ ?>
            <tr>
                <td><?php echo $row['r_no']; ?></td>
                <td><?php echo $row['pres_id']; ?></td>
                <td><?php echo $row['drug']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>₹ <?php echo $row['total']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['doctor_name']; ?></td>
            </tr>
            <?php } ?>

        </table>
    </div>

    <div class="print-section">
        <button onclick="window.print()">🖨 Print Receipt</button>
    </div>

    <?php
    } else {
        echo "<div class='no-data'>No receipts found.</div>";
    }

    mysqli_close($link);
    ?>

</div>

</body>
</html>
