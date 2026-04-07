<?php
include 'db_connect.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
  $username = $conn->real_escape_string($_POST['username']);
  $password = $conn->real_escape_string($_POST['password']);

  // Check if username exists
  $res = $conn->query("SELECT id FROM users WHERE username='$username'");
  if($res->num_rows > 0){
    echo "<script>alert('Username already taken.'); window.location='register.html';</script>";
    exit;
  }

  $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'employee')";
  if($conn->query($sql)){
    echo "<script>alert('Registration successful. Please login.'); window.location='index.html';</script>";
  } else {
    echo "<script>alert('Error.'); window.location='register.html';</script>";
  }
}
?>