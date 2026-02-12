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
    <title>Pharmacy Drug Section</title>
    <link rel="stylesheet" href="drugs.css">
</head>
<body>

<div class="main-container">

    <div class="header">
        <h1>💊 Available Drugs</h1>
        <a href="welcome.php" class="back-btn">⬅ Go Back</a>
    </div>

    <div class="drug-container">

        <?php
        $sql = "SELECT * FROM drugs WHERE availability='yes'";
        $res = mysqli_query($link, $sql);

        if($res && mysqli_num_rows($res) > 0){

            while($row = mysqli_fetch_assoc($res)){
        ?>

            <div class="drug-card">
                <h3><?php echo htmlspecialchars($row['drug_name']); ?></h3>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <span class="available">Available</span>
            </div>

        <?php
            }
        } else {
            echo "<p class='no-drug'>No Drugs Available Right Now.</p>";
        }

        mysqli_close($link);
        ?>

    </div>

</div>

</body>
</html>
