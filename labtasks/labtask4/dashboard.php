<?php
// dashboard.php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$search = trim($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? 'name';       // name or marks
$order = strtoupper($_GET['order'] ?? 'ASC') === 'DESC' ? 'DESC' : 'ASC';

// allowed sort columns
$allowedSort = ['name','marks'];
if (!in_array($sort, $allowedSort)) $sort = 'name';

// build query
$sql = "SELECT id, name, roll_no, email, marks, department FROM students";
$params = [];
$types = '';
if ($search !== '') {
    $sql .= " WHERE name LIKE ? OR roll_no LIKE ?";
    $like = "%$search%";
    $params[] = $like; $params[] = $like;
    $types .= 'ss';
}
$sql .= " ORDER BY $sort $order";

$stmt = $mysqli->prepare($sql);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();
$students = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - Student Management</title>
  <style>
    body{font-family:Arial;padding:20px;max-width:1000px;margin:auto;}
    table{width:100%;border-collapse:collapse;margin-top:10px;}
    th,td{padding:8px;border:1px solid #ddd;text-align:left;}
    th a{color:inherit;text-decoration:none;}
    .top{display:flex;justify-content:space-between;align-items:center;gap:10px}
    .search{display:flex;gap:6px}
    .btn{padding:6px 10px;text-decoration:none;border:1px solid #333;border-radius:4px;}
  </style>
</head>
<body>
  <div class="top">
    <h2>Welcome, <?= e($_SESSION['user_name']) ?></h2>
    <div>
      <a class="btn" href="add_student.php">Add Student</a>
      <a class="btn" href="logout.php">Logout</a>
    </div>
  </div>

  <form method="get" class="search" style="margin-top:10px">
    <input name="search" placeholder="Search by name or roll" value="<?= e($search) ?>">
    <select name="sort">
      <option value="name" <?= $sort==='name'?'selected':'' ?>>Sort: Name</option>
      <option value="marks" <?= $sort==='marks'?'selected':'' ?>>Sort: Marks</option>
    </select>
    <select name="order">
      <option value="ASC" <?= $order==='ASC'?'selected':'' ?>>ASC</option>
      <option value="DESC" <?= $order==='DESC'?'selected':'' ?>>DESC</option>
    </select>
    <button type="submit">Apply</button>
  </form>

  <table>
    <thead>
      <tr>
        <th>Name</th>
        <th>Roll No</th>
        <th>Email</th>
        <th>Marks</th>
        <th>Department</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if(empty($students)): ?>
        <tr><td colspan="6">No students found.</td></tr>
      <?php else: ?>
        <?php foreach($students as $s): ?>
          <tr>
            <td><?= e($s['name']) ?></td>
            <td><?= e($s['roll_no']) ?></td>
            <td><?= e($s['email']) ?></td>
            <td><?= e($s['marks']) ?></td>
            <td><?= e($s['department']) ?></td>
            <td>
              <a href="edit_student.php?id=<?= $s['id'] ?>">Edit</a> |
              <a href="delete_student.php?id=<?= $s['id'] ?>" onclick="return confirm('Delete student?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
