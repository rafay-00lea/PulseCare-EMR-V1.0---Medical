<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "patient_system"; // CHANGE THIS to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection [cite: 57]
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>