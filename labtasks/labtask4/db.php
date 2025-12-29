<?php
// db.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // change if needed
define('DB_PASS', '');          // change if needed
define('DB_NAME', 'student_system');

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}

// helper to escape output
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
