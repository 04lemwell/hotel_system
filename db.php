<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "users_login";

#connection here
$conn = new mysqli($servername, $username, $password, $dbname);

#check conn here
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
