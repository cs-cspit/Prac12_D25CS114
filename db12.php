<?php
$host = "localhost";
$user = "root";       
$pass = "";           
$db   = "database";   

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}


$conn->query("CREATE TABLE IF NOT EXISTS events12 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    event_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
?>
