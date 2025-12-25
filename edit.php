<?php
include 'db_connect.php';
$id = $_GET['id'];
$sql = "SELECT * FROM patients WHERE id=$id"; // Fixed syntax error from PDF [cite: 93]
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Edit Patient Record</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo $row['email']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" value="<?php echo $row['age']; ?>" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-warning">Update Patient</button>
    </form>
</body>
</html>