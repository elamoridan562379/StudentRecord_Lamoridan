<?php
require 'database.php';
$db = (new Database())->connect();
$stmt = $db->query("SELECT * FROM user");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Class Record Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f9;
            font-family: 'Arial', sans-serif;
        }
        .container {
            max-width: 900px;
        }
        h2 {
            color: #333;
            font-size: 28px;
            text-align: center;
            margin-bottom: 30px;
        }
        .table {
            width: 100%;
            table-layout: fixed;
        }
        .table th, .table td {
            text-align: center;
            padding: 15px;
            border: 1px solid #ddd;
        }
        .table th {
            background-color: #e0e0e0;
        }
        .btn-primary, .btn-danger, .btn-warning {
            width: 100px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <h2>Class Record Book</h2>
    <a href="create.php" class="btn btn-primary mb-3">Add Student</a>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?= htmlspecialchars($student['ID_Number']) ?></td>
                <td><?= htmlspecialchars($student['Name']) ?></td>
                <td><?= htmlspecialchars($student['Email']) ?></td>
                <td><?= htmlspecialchars($student['Course']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $student['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                </td>
                <td>
                    <a href="delete.php?id=<?= $student['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this student record?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
