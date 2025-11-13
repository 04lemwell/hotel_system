<?php
session_start();
?>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel System</title>
    <link rel="stylesheet" type="text/css" href="aboutus.css">
</head>
<body>  
    <nav class= "navbar">
        <div class="nav-left">
            <img src="hotelbg.jpg"  alt= "Hotel Logo" class="logo">
        </div>

        <div class="nav-center">
            <a href="index.php">Home</a>
            <a href="rooms.php">Rooms</a>
            <a href="booking.php">Bookings</a>
            <a href="aboutus.php">About Us</a>
        </div>
        
        <div class="nav-right">
    <div id="menu-toggle">&#9776;</div> <!-- Hamburger menu -->
    <div id="sidebar-card">
        <?php if (isset($_SESSION["username"])): ?>
        <a href="logout.php" class="btnn">Logout</a>

        <?php if ($_SESSION["username"] === "admin"): ?>
        <a href="adminpage.php" class="btnn">Admin Panel</a>
        <?php endif; ?>

        <?php else: ?>
        <a href="login.php" class="btnn">Login</a>
        <?php endif; ?>
    </div>
</div>

        </nav>
    <header class="hero-header">
        <h1>About Us!</h1>
        <h2></h2>
    </header>
    <body></body>
<footer class="footer">This project was developed by Dumasig Limuel, a Computer Engineering student, as part of a portfolio to showcase programming and web development skills.</footer>

</body>

<script src="aboutus.js"></script>
</html>