<?php
// register.php
session_start();
require 'db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$name) $errors[] = "Name required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm) $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        // check existing email
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $mysqli->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $ins->bind_param('sss', $name, $email, $hash);
            if ($ins->execute()) {
                $_SESSION['user_id'] = $ins->insert_id;
                $_SESSION['user_name'] = $name;
                header('Location: dashboard.php');
                exit;
            } else {
                $errors[] = "Registration failed, try again.";
            }
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - Student Management</title>
  <style>
    /* basic styles */
    body{font-family: Arial; padding:20px;max-width:700px;margin:auto;}
    .error{color:#b00020;}
    form{display:grid;gap:10px;}
    input{padding:8px;}
    button{padding:10px 15px;}
  </style>
</head>
<body>
  <h2>Register</h2>
  <?php if($errors): ?>
    <div class="error">
      <ul><?php foreach($errors as $err) echo "<li>".e($err)."</li>"; ?></ul>
    </div>
  <?php endif; ?>

  <form method="post">
    <input name="name" placeholder="Full Name" value="<?= e($_POST['name'] ?? '') ?>" required>
    <input name="email" placeholder="Email" value="<?= e($_POST['email'] ?? '') ?>" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <button type="submit">Register</button>
  </form>

  <p>Already have account? <a href="login.php">Login</a></p>
</body>
</html>
