<?php
session_start();
include 'db_connect.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!='employee'){ header('Location:index.html'); exit; }
$uid = (int)$_SESSION['id'];
$res = $conn->query("SELECT * FROM leaves WHERE user_id=$uid ORDER BY id DESC");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Leave History</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="container"><div class="card"><div class="topbar"><h2>Your Leave History</h2><div><a href="employee_dashboard.php">Back</a> | <a href="logout.php">Logout</a></div></div>
<?php
echo '<table class="table"><tr><th>#</th><th>Type</th><th>From</th><th>To</th><th>Reason</th><th>Status</th></tr>';
while($r = $res->fetch_assoc()){
  echo '<tr><td>'.$r['id'].'</td><td>'.$r['leave_type'].'</td><td>'.$r['from_date'].'</td><td>'.$r['to_date'].'</td><td>'.$r['reason'].'</td><td>'.$r['status'].'</td></tr>';
}
echo '</table>';
?></div></div>
</body></html>
