<?php
require_once "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = "staff";

    $stmt = mysqli_prepare($link,
    "INSERT INTO users (username, password, role) VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sss", $username, $password, $role);
    mysqli_stmt_execute($stmt);

    echo "Staff Registered Successfully!";
}
?>

<form method="post">
    <h2>Staff Register</h2>
    <input type="text" name="username" required>
    <input type="password" name="password" required>
    <button type="submit">Register Staff</button>
</form>
