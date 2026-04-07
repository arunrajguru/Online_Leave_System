<?php
session_start();
include 'db_connect.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){ header('Location:index.html'); exit; }

if($_SERVER['REQUEST_METHOD']=='POST'){
  $username = $conn->real_escape_string($_POST['username']);
  $password = $conn->real_escape_string($_POST['password']);
  $role = $conn->real_escape_string($_POST['role']);
  $conn->query("INSERT INTO users (username,password,role) VALUES ('$username','$password','$role')");
  header('Location: manage_users.php'); exit;
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Add User</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="container"><div class="card"><h3>Add User</h3>
<form method="POST">
<input name="username" required placeholder="Username">
<input name="password" required placeholder="Password">
<select name="role"><option value="employee">Employee</option><option value="admin">Admin</option></select>
<button class="btn">Add</button>
</form>
</div></div>
</body></html>
