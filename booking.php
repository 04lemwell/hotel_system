<?php
session_start();
include 'db_connect.php';
?>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel System</title>
    <link rel="stylesheet" type="text/css" href="booking.css">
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
    <main class="rooms-section">
        <header class="rooms-header">
            <h1>Book Your Perfect Stay With Us!</h1>
        </header>

        <section class="rooms">
            <?php
            $sql = "SELECT * FROM rooms";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "
                    <div class='room-card'>
                        <div class='room-header'>
                            <h3>Deluxe Room</h3>
                            <p>₱1000 / night</p>
                        </div>
                        <ul class='room-features'>
                            <li>Type: Deluxe</li>
                            <li>Status: Available</li>
                            <li>Description: Spacious room with sea view</li>
                        </ul>
                        <a href='books.php' class='btn'>Book Now</a>
                    </div>
                    ";
                }
            } else {
                echo '<p>No rooms available.</p>';
            }
            ?>

         </section>
    </main>
    <footer class="footer">
        <p>&copy; 2025 Hotel System. All rights reserved.</p>
    </footer>
</body>

<script src="booking.js"></script>
</html>