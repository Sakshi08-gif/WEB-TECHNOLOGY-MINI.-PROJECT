<?php
// Database configuration
$servername = "localhost";
$username   = "root";      // XAMPP ka default user
$password   = "";          // XAMPP mein default blank hota hai
$dbname     = "travelhub";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
