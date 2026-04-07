<?php
include 'db_connect.php';
session_start();
if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $username = $conn->real_escape_string($_POST['username']);
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE username='$username' LIMIT 1";
  $result = $conn->query($sql);
  if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    // For simplicity this demo uses plain-text passwords.
    if($password === $row['password']){
      $_SESSION['username'] = $row['username'];
      $_SESSION['role'] = $row['role'];
      $_SESSION['id'] = $row['id'];
      if($row['role'] == 'admin'){
        header('Location: admin_dashboard.php'); exit;
      } else {
        header('Location: employee_dashboard.php'); exit;
      }
    } else {
      echo "<script>alert('Invalid credentials'); window.location='index.html';</script>";
    }
  } else {
    echo "<script>alert('User not found'); window.location='index.html';</script>";
  }
}
?>