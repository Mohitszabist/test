<?php
$conn = new mysqli("localhost", "root", "", "onlineshop_lab3");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT o.order_id, c.name AS customer_name, o.order_date, 
               SUM(oi.quantity) AS total_qty
        FROM orders o
        JOIN customers c ON o.customer_id = c.customer_id
        JOIN order_items oi ON o.order_id = oi.order_id
        GROUP BY o.order_id";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Orders</title>
  <style>
    body { font-family: Arial; background: #f9f9f9; text-align: center; }
    h2 { color: #007bff; }
    table { width: 70%; margin: 20px auto; border-collapse: collapse; background: white; }
    th, td { padding: 10px; border: 1px solid #ccc; }
    th { background: #007bff; color: white; }
  </style>
</head>
<body>
<h2>Orders List</h2>
<table>
  <tr><th>Order ID</th><th>Customer Name</th><th>Order Date</th><th>Total Quantity</th></tr>
  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['order_id'] ?></td>
      <td><?= $row['customer_name'] ?></td>
      <td><?= $row['order_date'] ?></td>
      <td><?= $row['total_qty'] ?></td>
    </tr>
  <?php } ?>
</table>
<a href="index.php"><button class="btn">Back to Home</button></a>
</body>
</html>
