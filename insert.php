<?php
include 'db_connect.php';

$name = $_POST['name'];
$email = $_POST['email'];
$age = $_POST['age'];

// Using Prepared Statements for Security (Best Practice)
$stmt = $conn->prepare("INSERT INTO patients (name, email, age) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $name, $email, $age);

if ($stmt->execute()) {
    header("Location: index.php"); // Redirect back to view [cite: 75]
} else {
    echo "Error: " . $conn->error;
}
$stmt->close();
?>