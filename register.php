<?php
require_once "config.php";

$username = $password = $role = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST["username"]);
    $password = password_hash(trim($_POST["password"]), PASSWORD_DEFAULT);
    $role = $_POST["role"];

    $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $username, $password, $role);

    if(mysqli_stmt_execute($stmt)){
        echo "Registration successful!";
    } else{
        echo "Error!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($link);
}
?>

<form method="post">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>

    <select name="role" required>
        <option value="">Select Role</option>
        <option value="admin">Admin</option>
        <option value="staff">Staff</option>
        <option value="member">Member</option>
    </select><br><br>

    <input type="submit" value="Register">
</form>
