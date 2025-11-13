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
    <link rel="stylesheet" type="text/css" href="index.css">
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
    <div id="menu-toggle">&#9776;</div> 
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
        <h1>Experience Comfort and Luxury</h1>
        <h2>Book your stay with us today!</h2>
        <a href="booking.php" class="btn">Book Now</a>
    </header>
    <div class="intro-section">
        <h2>Welcome to Our Hotel</h2>
        <p>Discover a place where modern elegance meets tropical comfort. 
                Indulge in beautifully designed spaces, soothing pools, and world-class dining
                 — all crafted to help you unwind and reconnect. 
                 Whether for a peaceful escape or a city retreat, every moment here feels like a getaway worth remembering.</p>
        </div>
    <section class="features">
            <div class="feature">
            <img src="room.jpg" alt="Feature 1">
            <h3>Luxurious Rooms</h3>
            <p>Experience the comfort of our well-furnished rooms with modern amenities.</p>
            <a href="rooms.php">See All</a>
        </div>
        <div class="feature">
            <img src="finedining.jpg" alt="Feature 2">
            <h3>Fine Dining</h3>
            <p>Savor exquisite cuisines prepared by our world-class chefs.</p>
        </div>
        <div class="feature">
            <img src="pool.jpg" alt="Feature 3">
            <h3>Luxury Pool</h3>
            <p>Relax and rejuvenate with our exclusive spa treatments.</p>
        </div>
        <div class="feature">
            <img src="gymhotel.jpg" alt="Feature 4">
            <h3>Hotel Gym</h3>
            <p>Stay strong and energized even on vacation — fitness meets comfort.</p>
        </div>
        <div class="feature">
            <img src="hotelview.jpg" alt="Feature 5">
            <h3>Beach View</h3>
            <p>Wake up to waves, unwind to sunsets.</p>
        </div>
    </section>
    <footer class="footer">
        <p>&copy; 2025 Hotel System. All rights reserved.</p>
    </footer>

</body>
<script src="index.js"></script>

</html>