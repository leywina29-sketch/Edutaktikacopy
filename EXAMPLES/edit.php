<?php
include 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$message = "";

// Fetch student data
if ($id > 0) {
    $stmt = $mysqli->prepare("SELECT * FROM list WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} else {
    die("Invalid student ID.");
}

// Update student data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    // Add more fields as needed

    $stmt = $mysqli->prepare("UPDATE list SET name = ?, email = ? WHERE id = ?");
    $stmt->bind_param("ssi", $name, $email, $id);
    if ($stmt->execute()) {
        $message = "Student updated successfully!";
        // Optionally redirect:
        // header("Location: studentlist.php");
        // exit;
    } else {
        $message = "Error updating student.";
    }
    $stmt->close();
    // Refresh student data
    $stmt = $mysqli->prepare("SELECT * FROM list WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>
    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Name: <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required></label><br><br>
        <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required></label><br><br>
        <!-- Add more fields as needed -->
        <button type="submit">Update</button>
        <a href="studentlist.php">Back to List</a>
    </form>
</body>
</html>