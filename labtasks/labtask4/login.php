<?php
// login.php
session_start();
require 'db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required.";
    if (!$password) $errors[] = "Password required.";

    if (empty($errors)) {
        $stmt = $mysqli->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->bind_result($id, $name, $hash);
        if ($stmt->fetch() && password_verify($password, $hash)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            header('Location: dashboard.php');
            exit;
        } else {
            $errors[] = "Invalid email or password.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Student Management</title>
  <style>body{font-family:Arial;padding:20px;max-width:700px;margin:auto;}form{display:grid;gap:10px;}input{padding:8px;}button{padding:10px 15px;} .error{color:#b00020;}</style>
</head>
<body>
  <h2>Login</h2>
  <?php if($errors): ?><div class="error"><ul><?php foreach($errors as $e) echo "<li>".e($e)."</li>"; ?></ul></div><?php endif; ?>
  <form method="post">
    <input name="email" placeholder="Email" value="<?= e($_POST['email'] ?? '') ?>" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
  <p>No account? <a href="register.php">Register</a></p>
</body>
</html>
