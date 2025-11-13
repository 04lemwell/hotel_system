<?php
session_start();
?>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel System</title>
    <link rel="stylesheet" type="text/css" href="rooms.css">
</head>
<body>  
    <nav class="navbar">
        <div class="nav-left">
            <img src="hotelbg.jpg" alt="Hotel Logo" class="logo">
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

    <header class="header">
        <h1>Every room tells a story of comfort, calm, and care</h1>
    </header>

    <main class="room-features">
        <div class="features">
            <img src="deluxeroom.jpg" alt="Room 1" class="header-image">
            <h1>Deluxe Room</h1>
            <p>Our Deluxe Rooms offer a perfect blend of comfort and style, featuring modern amenities
                and elegant decor to ensure a relaxing stay.</p>
        </div>
        <div class="features">
            <img src="executiveroom.jpg" alt="Room 2" class="header-image">
            <h1>Executive Room</h1>
            <p>Experience the pinnacle of luxury in our Executive Rooms, designed for both business and 
                leisure travelers seeking sophistication and convenience.</p>
        </div>
        <div class="features">
            <img src="presidentialsuite.jpg" alt="Room 3" class="header-image">
            <h1>Presidential Suite</h1>
            <p>Indulge in the ultimate luxury with our Presidential Suite, offering expansive living
                spaces, premium amenities, and breathtaking views for an unforgettable stay.</p>
        </div>

        <button class="prev"><</button>
        <button class="next">></button>
        <a href="booking.php" class="btn">Book Now</a>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Hotel System. All rights reserved.</p>
    </footer>

    <script src="roomscript.js"></script>
</body>
</html>
