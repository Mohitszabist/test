<?php
$conn = new mysqli("localhost", "root", "", "onlineshop_lab3");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$result = $conn->query("SELECT * FROM customers");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Online Shopping Management System</title>
  <style>
    body { font-family: Arial; background: #f2f2f2; text-align: center; }
    h2 { color: #007bff; margin-top: 30px; }
    table { width: 80%; margin: 20px auto; border-collapse: collapse; background: white; }
    th, td { padding: 10px; border: 1px solid #ccc; }
    th { background: #007bff; color: white; }
    tr:nth-child(even) { background: #f9f9f9; }
    .btn {
      padding: 10px 20px; margin: 10px; background: #007bff; color: white;
      border: none; border-radius: 5px; cursor: pointer;
    }
    .btn:hover { background: #0056b3; }
  </style>
</head>
<body>

<h2>Welcome to Online Shopping Management System</h2>

<table>
  <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th></tr>
  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['customer_id'] ?></td>
      <td><?= $row['name'] ?></td>
      <td><?= $row['email'] ?></td>
      <td><?= $row['phone'] ?></td>
    </tr>
  <?php } ?>
</table>

<a href="orders.php"><button class="btn">View Orders</button></a>
<a href="products.php"><button class="btn">View Products</button></a>
<a href="suppliers.php"><button class="btn">View Suppliers</button></a>

</body>
</html>
