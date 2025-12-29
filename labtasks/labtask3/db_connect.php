<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS onlineshop_lab3";
if ($conn->query($sql) === TRUE) {
  echo "Database created successfully.<br>";
} else {
  echo "Error creating database: " . $conn->error;
}

$conn->select_db("onlineshop_lab3");

// Drop old tables if they exist
$conn->query("SET FOREIGN_KEY_CHECKS=0");
$conn->query("DROP TABLE IF EXISTS order_items, orders, products, categories, suppliers, customers");
$conn->query("SET FOREIGN_KEY_CHECKS=1");

// Create tables
$conn->query("CREATE TABLE customers (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  phone VARCHAR(20)
)");

$conn->query("CREATE TABLE categories (
  category_id INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(50)
)");

$conn->query("CREATE TABLE products (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  price DECIMAL(10,2),
  category_id INT,
  FOREIGN KEY (category_id) REFERENCES categories(category_id)
)");

$conn->query("CREATE TABLE orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT,
  order_date DATE,
  FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
)");

$conn->query("CREATE TABLE order_items (
  item_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  product_id INT,
  quantity INT,
  FOREIGN KEY (order_id) REFERENCES orders(order_id),
  FOREIGN KEY (product_id) REFERENCES products(product_id)
)");

$conn->query("CREATE TABLE suppliers (
  supplier_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  contact VARCHAR(50),
  product_id INT,
  FOREIGN KEY (product_id) REFERENCES products(product_id)
)");

// Insert sample data
$conn->query("INSERT INTO customers (name, email, phone) VALUES
('Bhoomi', 'bhoomi@example.com', '03001234567'),
('Teesha', 'teesha@example.com', '03111234567'),
('Sineha', 'sineha@example.com', '03221234567'),
('Nancy', 'nancy@example.com', '03331234567'),
('Kajal', 'Kajal@example.com', '03441234567');

$conn->query("INSERT INTO categories (category_name) VALUES
('Electronics'),
('Clothing'),
('Home Appliances'),
('Books'),
('Groceries')");

$conn->query("INSERT INTO products (name, price, category_id) VALUES
('Smartphone', 45000, 1),
('Laptop', 85000, 1),
('T-shirt', 1200, 2),
('Refrigerator', 65000, 3),
('Novel', 900, 4)");

$conn->query("INSERT INTO suppliers (name, contact, product_id) VALUES
('TechLine Pvt Ltd', '021-1234567', 1),
('CoolMart Suppliers', '021-7654321', 4),
('UrbanWear Distributors', '021-9988776', 3)");

$conn->query("INSERT INTO orders (customer_id, order_date) VALUES
(1, '2025-10-01'),
(2, '2025-10-02'),
(3, '2025-10-03'),
(4, '2025-10-04'),
(5, '2025-10-05')");

$conn->query("INSERT INTO order_items (order_id, product_id, quantity) VALUES
(1, 1, 2),
(1, 3, 1),
(2, 2, 1),
(3, 4, 1),
(4, 5, 3),
(5, 1, 1)");

echo "All tables and sample data inserted successfully.";
$conn->close();
?>
