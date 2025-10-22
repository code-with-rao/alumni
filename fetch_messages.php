<?php
session_start();
include 'admin/db_connect.php';
header('Content-Type: application/json');

// create table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS chat_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  user_name VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$res = $conn->query("SELECT * FROM chat_messages ORDER BY id DESC LIMIT 50");
$msgs = [];
while($row = $res->fetch_assoc()){
  $msgs[] = $row;
}
echo json_encode(array_reverse($msgs));
?>
