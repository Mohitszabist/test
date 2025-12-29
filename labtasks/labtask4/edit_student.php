<?php
// edit_student.php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: dashboard.php'); exit; }

// fetch
$stmt = $mysqli->prepare("SELECT id, name, roll_no, email, marks, department FROM students WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$student = $res->fetch_assoc();
$stmt->close();

if (!$student) { header('Location: dashboard.php'); exit; }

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
        $u = $mysqli->prepare("UPDATE students SET name=?, roll_no=?, email=?, marks=?, department=? WHERE id=?");
        $u->bind_param('sssisi', $name, $roll, $email, $marks, $dept, $id);
        if ($u->execute()) {
            header('Location: dashboard.php');
            exit;
        } else {
            $errors[] = "Update failed: " . $u->error;
        }
        $u->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Student</title>
  <style>body{font-family:Arial;padding:20px;max-width:700px;margin:auto;}form{display:grid;gap:10px;}input{padding:8px;}button{padding:10px 15px;} .error{color:#b00020;}</style>
</head>
<body>
  <h2>Edit Student</h2>
  <?php if($errors): ?><div class="error"><ul><?php foreach($errors as $err) echo "<li>".e($err)."</li>"; ?></ul></div><?php endif; ?>

  <form method="post">
    <input name="name" placeholder="Name" value="<?= e($_POST['name'] ?? $student['name']) ?>" required>
    <input name="roll_no" placeholder="Roll Number" value="<?= e($_POST['roll_no'] ?? $student['roll_no']) ?>" required>
    <input name="email" placeholder="Email" value="<?= e($_POST['email'] ?? $student['email']) ?>">
    <input name="marks" placeholder="Marks" value="<?= e($_POST['marks'] ?? $student['marks']) ?>" type="number" min="0">
    <input name="department" placeholder="Department" value="<?= e($_POST['department'] ?? $student['department']) ?>">
    <button type="submit">Update</button>
  </form>
  <p><a href="dashboard.php">Back to dashboard</a></p>
</body>
</html>
