<?php
require 'database.php';
$db = (new Database())->connect();

if (!isset($_GET['id'])) {
    die("User ID not provided.");
}

$id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM user WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ID_Number = $_POST['ID_Number'];
    $Name = $_POST['Name'];
    $Email = $_POST['Email'];
    $Course = $_POST['Course'];

    $update = $db->prepare("UPDATE user SET ID_Number=?, Name=?, Email=?, Course=? WHERE id=?");
    if ($update->execute([$ID_Number, $Name, $Email, $Course, $id])) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error updating user.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm p-4">
        <h2 class="mb-4 text-warning">✏ Edit User</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">ID Number</label>
                <input type="text" name="ID_Number" class="form-control" value="<?= htmlspecialchars($user['ID_Number']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="Name" class="form-control" value="<?= htmlspecialchars($user['Name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="Email" name="Email" class="form-control" value="<?= htmlspecialchars($user['Email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Course</label>
                <input type="text" name="Course" class="form-control" value="<?= htmlspecialchars($user['Course']) ?>" required>
            </div>
            <button type="submit" class="btn btn-warning">Update</button>
            <a href="index.php" class="btn btn-secondary">⬅ Back</a>
        </form>
    </div>
</div>
</body>
</html>
