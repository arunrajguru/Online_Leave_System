<?php
session_start();
include 'db_connect.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){ header('Location:index.html'); exit; }

if(isset($_GET['id']) && isset($_GET['status'])){
  $id = (int)$_GET['id'];
  $status = $conn->real_escape_string($_GET['status']);
  $conn->query("UPDATE leaves SET status='$status' WHERE id=$id");
}
header('Location: admin_dashboard.php'); exit;
?>