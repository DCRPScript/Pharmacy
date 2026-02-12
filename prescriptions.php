<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Prescription Details</title>
    <link rel="stylesheet" href="prescriptions.css">
</head>
<body>

<div class="container">
    <h2>Prescription Details</h2>

    <?php
    $sql = "SELECT * FROM prescription_detail"; 
    if ($res = mysqli_query($link, $sql)) { 
        if (mysqli_num_rows($res) > 0) { 
            echo "<table>";
            echo "<tr>";
            echo "<th>PRESCRIPTION ID</th>";
            echo "<th>DRUG NAME</th>";
            echo "<th>CONDITION</th>";
            echo "<th>DOSE</th>";
            echo "<th>QUANTITY</th>";
            echo "<th>DOCTOR NAME</th>";
            echo "</tr>";

            while ($row = mysqli_fetch_assoc($res)) {
                echo "<tr>";
                echo "<td>".htmlspecialchars($row['pres_id'])."</td>";
                echo "<td>".htmlspecialchars($row['drug_name'])."</td>";
                echo "<td>".htmlspecialchars($row['condition_'])."</td>";
                echo "<td>".htmlspecialchars($row['dose'])."</td>";
                echo "<td>".htmlspecialchars($row['quantity'])."</td>";
                echo "<td>".htmlspecialchars($row['doctor_name'])."</td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<p class='no-record'>No records found.</p>";
        }
    } else {
        echo "ERROR: " . mysqli_error($link);
    }
    mysqli_close($link);
    ?>

    <div class="btn-container">
        <a href="welcome.php" class="btn">GO BACK</a>
    </div>
</div>

</body>
</html>
