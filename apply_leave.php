<?php
session_start();
include 'db_connect.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!='employee'){ header('Location:index.html'); exit; }

if($_SERVER['REQUEST_METHOD']=='POST'){
  $uid = (int)$_SESSION['id'];
  $type = $conn->real_escape_string($_POST['type']);
  $from = $conn->real_escape_string($_POST['from']);
  $to = $conn->real_escape_string($_POST['to']);
  $reason = $conn->real_escape_string($_POST['reason']);
  $conn->query("INSERT INTO leaves (user_id, leave_type, from_date, to_date, reason) VALUES ($uid, '$type', '$from', '$to', '$reason')");
  echo "<script>alert('Leave applied'); window.location='employee_dashboard.php';</script>";
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Apply Leave</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="container"><div class="card"><h3>Apply Leave</h3>
<form method="POST">
<select name="type" required>
  <option value="Sick">Sick</option>
  <option value="Casual">Casual</option>
  <option value="Earned">Earned</option>
</select>
<label>From</label><input type="date" name="from" required>
<label>To</label><input type="date" name="to" required>
<label>Reason</label><textarea name="reason" required></textarea>
<button class="btn">Apply</button>
</form></div></div>
</body></html>
