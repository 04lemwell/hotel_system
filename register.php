<?php
session_start();
include 'db.php';

$showError = false;
$showSuccess = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $confirm = trim($_POST["confirm_password"]);
    $email = trim($_POST["email"]);
    // Check if passwords match
    if ($password !== $confirm) {
        $showError = "Passwords do not match.";
    } else {
        // Check if username already exists
        $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $showError = "Username already exists.";
        } else {
            // Default role = "user"
            $role = "user";

            // Insert new user
            $insert = $conn->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'user')");
            $insert->bind_param("sss", $username, $password, $email);


            if ($insert->execute()) {
                $showSuccess = true;
                header("Location: login.php?registered=1");
                exit();
            } else {
                $showError = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" type="text/css" href="login.css"> <!-- you can use same CSS -->
</head>
<body class="login-body">
    <div class="login-card">
        <h2>Register</h2>

        <form method="post">
            Username: 
            <input type="text" name="username" required><br><br>

            Password: 
            <input type="password" name="password" id="password" required><br><br>

            Confirm Password: 
            <input type="password" name="confirm_password" id="confirm_password" required><br><br>
            Email: 
            <input type="text" name="email" required><br><br>

            <?php if ($showError): ?>
                <p style="color: red;"><?= htmlspecialchars($showError) ?></p>
            <?php endif; ?>

            <?php if ($showSuccess): ?>
                <p style="color: green;">Registration successful!</p>
            <?php endif; ?>

            <input type="submit" value="Register">
        </form>

        <p>Already have an account? <a href="login.php">Login Here!</a></p>
    </div>
</body>
</html>
