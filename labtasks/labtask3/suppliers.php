<?php
$conn = new mysqli("localhost", "root", "", "onlineshop_lab3");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT s.name AS supplier_name, s.contact, p.name AS product_name
        FROM suppliers s
        JOIN products p ON s.product_id = p.product_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Suppliers</title>
  <style>
    body { font-family: Arial; background: #f9f9f9; text-align: center; }
    h2 { color: #007bff; }
    table { width: 70%; margin: 20px auto; border-collapse: collapse; background: white; }
    th, td { padding: 10px; border: 1px solid #ccc; }
    th { background: #007bff; color: white; }
  </style>
</head>
<body>
<h2>Suppliers List</h2>
<table>
  <tr><th>Supplier Name</th><th>Contact</th><th>Product Supplied</th></tr>
  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['supplier_name'] ?></td>
      <td><?= $row['contact'] ?></td>
      <td><?= $row['product_name'] ?></td>
    </tr>
  <?php } ?>
</table>
<a href="index.php"><button class="btn">Back to Home</button></a>
</body>
</html>
