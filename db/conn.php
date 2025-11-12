<?php
// C:\xampp\htdocs\www\lab_8\db\conn.php
$servername = "localhost";
$username   = "root";
$password   = "";        // XAMPP default
$dbname     = "client";  // per professor's DB name

// Create connection (mysqli_connect, as per slides)
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// Optional: set charset
mysqli_set_charset($conn, "utf8mb4");
