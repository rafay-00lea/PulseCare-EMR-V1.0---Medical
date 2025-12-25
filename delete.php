<?php
include 'db_connect.php';

$id = $_GET['id'];

// Using prepared statement for deletion
$stmt = $conn->prepare("DELETE FROM patients WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php"); // Redirect after delete
} else {
    echo "Error deleting record: " . $conn->error;
}
?>