<?php
$conn = new mysqli("localhost", "root", "", "onlineshop_lab3");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT p.product_id, p.name AS product_name, c.category_name, p.price
        FROM products p
        JOIN categories c ON p.category_id = c.category_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Products</title>
  <style>
    body { font-family: Arial; background: #f9f9f9; text-align: center; }
    h2 { color: #007bff; }
    table { width: 70%; margin: 20px auto; border-collapse: collapse; background: white; }
    th, td { padding: 10px; border: 1px solid #ccc; }
    th { background: #007bff; color: white; }
  </style>
</head>
<body>
<h2>Products List</h2>
<table>
  <tr><th>Product ID</th><th>Product Name</th><th>Category</th><th>Price (PKR)</th></tr>
  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['product_id'] ?></td>
      <td><?= $row['product_name'] ?></td>
      <td><?= $row['category_name'] ?></td>
      <td><?= number_format($row['price'], 2) ?></td>
    </tr>
  <?php } ?>
</table>
<a href="index.php"><button class="btn">Back to Home</button></a>
</body>
</html>
