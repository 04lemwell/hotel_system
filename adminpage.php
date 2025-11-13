<?php
include 'db_connect.php';
$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" type="text/css" href="adminpage.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body class="admin-body">
  <nav class="navbar">
    <div class="nav-left">
      <h1>Admin Dashboard</h1>
    </div>
    <div class="nav-center">
      <a href="index.php" class="btn">Home</a>
      <button class="btn">Bookings</button>
      <button class="btn">Payments</button>
      <button class="btn">Users</button>
      <button class="btn">Report</button>
    </div>
    <div class="nav-right">
      <a href="logout.php" class="btnn">Logout</a>
    </div>
  </nav>

  <!-- Sections go here -->
  <div id="bookings-section">
    <table>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Room Type</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Guests</th>
        <th>Payment Method</th>
        <th>Status</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['fullname']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['room_type']}</td>
            <td>{$row['checkin']}</td>
            <td>{$row['checkout']}</td>
            <td>{$row['guests']}</td>
            <td>{$row['payment_method']}</td>
            <td>{$row['status']}</td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='10'>No bookings yet.</td></tr>";
      }
      ?>
    </table>
  </div>

  <div id="payments-section" style="display:none;">
    <h2>Payments Section</h2>
    <p>Payment data will appear here.</p>
  </div>

  <div id="users-section" style="display:none;">
    <h2>Users Section</h2>
    <p>List of registered users will appear here.</p>
  </div>

  <div id="report-section" style="display:none;">
    <h2>Reports Section</h2>
    <p>Summary reports will appear here.</p>
  </div>

  <div class="back">
    <a href="index.php">← Back to Home</a>
  </div>

  <script src="adminpage.js"></script>
</body>
</html>
