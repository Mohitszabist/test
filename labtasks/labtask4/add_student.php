<?php
// add_student.php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $roll = trim($_POST['roll_no'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $marks = intval($_POST['marks'] ?? 0);
    $dept = trim($_POST['department'] ?? '');

    if (!$name) $errors[] = "Name required.";
    if (!$roll) $errors[] = "Roll number required.";

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO students (name, roll_no, email, marks, department) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssds', $name, $roll, $email, $marks, $dept); // marks as d to accept numeric
        if ($stmt->execute()) {
            header('Location: dashboard.php');
            exit;
        } else {
            $errors[] = "Failed to add student: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Student</title>
  <style>body{font-family:Arial;padding:20px;max-width:700px;margin:auto;}form{display:grid;gap:10px;}input,select{padding:8px;}button{padding:10px 15px;} .error{color:#b00020;}</style>
</head>
<body>
  <h2>Add Student</h2>
  <?php if($errors): ?><div class="error"><ul><?php foreach($errors as $err) echo "<li>".e($err)."</li>"; ?></ul></div><?php endif; ?>
  <form method="post">
    <input name="name" placeholder="Name" value="<?= e($_POST['name'] ?? '') ?>" required>
    <input name="roll_no" placeholder="Roll Number" value="<?= e($_POST['roll_no'] ?? '') ?>" required>
    <input name="email" placeholder="Email" value="<?= e($_POST['email'] ?? '') ?>">
    <input name="marks" placeholder="Marks" value="<?= e($_POST['marks'] ?? '') ?>" type="number" min="0">
    <input name="department" placeholder="Department" value="<?= e($_POST['department'] ?? '') ?>">
    <button type="submit">Add</button>
  </form>
  <p><a href="dashboard.php">Back to dashboard</a></p>
</body>
</html>
