<?php
session_start();
include 'admin/db_connect.php';

if(!isset($_SESSION['login_id'])) die("Not logged in");

$msg = $conn->real_escape_string($_POST['message']);
$uid = $_SESSION['login_id'];
$uname = isset($_SESSION['login_name']) ? $_SESSION['login_name'] : 'User'.$uid;

$conn->query("INSERT INTO chat_messages(user_id,user_name,message) VALUES($uid,'$uname','$msg')");
?>
