<?php
include 'db_connect.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$age = $_POST['age'];

$sql = "UPDATE patients SET name='$name', email='$email', age='$age' WHERE id='$id'"; // [cite: 109]

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error updating record: " . $conn->conn_error;
}
?>