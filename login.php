<?php
session_start();
include 'db.php';

$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT username, password, role FROM users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $_SESSION["username"] = $row["username"];
        $_SESSION["role"] = $row["role"];


        if ($row["role"] === "admin") {
            header("Location: adminpage.php"); // admin page
        } else {
            header("Location: index.php"); // normal user home
        }
        exit();
    } else {
        $showError = true;
    }
}
?>

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" type="text/css" href="login.css">
</head>
<body class="login-body">
    <div class="login-card">
        <h2>Login</h2>
        <form method="post">
            Username: <input type="text" name="username" required><br><br>
            Password: <input type="password" name="password" id="password" required>
            <input type="checkbox" onclick="togglePassword()"> Show Password<br><br>

            <?php if ($showError): ?>
                <p style="color: red; margin: 0 0 10px 0;">Invalid username or password.</p>
            <?php endif; ?>
            <input type="submit" value="Login">
        </form>
        <p>Don't have an account? <a href="register.php">Register Here!</a></p>
    </div>
</body>
</html>
<script src="script.js"></script>