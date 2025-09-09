<?php
require 'database.php';
$db = (new Database())->connect();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ID_Number = $_POST['ID_Number'];
    $Name = $_POST['Name'];
    $Email = $_POST['Email'];
    $Course = $_POST['Course'];

    $stmt = $db->prepare("INSERT INTO user (ID_Number, Name, Email, Course) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$ID_Number, $Name, $Email, $Course])) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error adding student.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f9;
            font-family: 'Arial', sans-serif;
        }
        .container {
            max-width: 800px;
        }
        h2 {
            color: #333;
            font-size: 28px;
            text-align: center;
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: normal;
        }
        .btn-primary, .btn-secondary {
            width: 100%;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="card shadow-sm">
        <h2>Add Student Record</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Student ID</label>
                <input type="text" name="ID_Number" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="Name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="Email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Course</label>
                <input type="text" name="Course" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>
</body>
</html>
