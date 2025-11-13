<?php
include 'db_connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $fullname = $_POST['FullName'];
  $email = $_POST['EmailAddress'];
  $phone = $_POST['PhoneNumber'];
  $room_type = $_POST['room_type'];
  $checkin = $_POST['checkin'];
  $checkout = $_POST['checkout'];
  $guests = $_POST['guests'];
  $payment_method = $_POST['payment'];
    $sql = "INSERT INTO bookings (fullname, email, phone, room_type, checkin, checkout,  guests, payment_method)
        VALUES ('$fullname', '$email', '$phone', '$room_type', '$checkin', '$checkout', '$guests' , '$payment_method')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Booking confirmed!');</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>




<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel System</title>
    <link rel="stylesheet" type="text/css" href="books.css">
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
        <button>Login</button>
    </div>
    </nav>
    <header class="booking-header">
</header>

<section class="booking-preview">
  <img src="presidentialsuite.jpg" alt="Room 1">
  <img src="finedining.jpg" alt="Room 2">
  <img src="hotelview.jpg" alt="Room 3">
</section>
    <div class="booking-title">
        <h1>Book Your Stay</h1>
    </div>
    <main class = "booking-form">
        <h2>Fill in your details to confirm your reservation</h2>
    <form action="books.php" method="POST">
          <label for="FullName">Full Name:</label>
      <input type="text" id="FullName" name="FullName">

      <label for="EmailAddress">Email Address:</label>
      <input type="text" id="EmailAddress" name="EmailAddress">

      <label for="PhoneNumber">Phone Number:</label>
      <input type="text" id="PhoneNumber" name="PhoneNumber">

      <label for="room_type">Room Type:</label>
      <select name="room_type" id="room_type" required>
        <option value="" disabled selected>Select room type</option>
        <option value="Deluxe Room">Deluxe Room</option>
        <option value="Executive Suite">Executive Suite</option>
        <option value="Presidential Suite">Presidential Suite</option>
      </select>

      <label for="checkin">Check-in Date & Time:</label>
      <input type="date" id="checkin" name="checkin" required>

      <label for="checkout">Check-out Date & Time:</label>
      <input type="date" id="checkout" name="checkout" required>

      <label for="guests">Number of Guests:</label>
      <input type="number" id="guests" name="guests" min="1" max="10" required>

      <label for="payment methods">Payment Method:</label>
      Cards(Credit/Debits): <input type="radio" id="payment methods" name="payment" value="credit card" required>
      Digital Wallet: <input type="radio" id="payment methods" name="payment" value="digital wallet" required>
      Cash: <input type="radio" id="payment methods" name="payment" value="cash" required>
      <button type="submit">Confirm Booking</button>
    </form>
  </div>
</main>

