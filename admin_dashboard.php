<?php
session_start();
include 'db_connect.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){ header('Location:index.html'); exit; }
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Admin Dashboard</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <div class="container">
    <div class="card">
      <div class="topbar">
        <h2>Admin Dashboard</h2>
        <div>Welcome, <?php echo $_SESSION['username']; ?> | <a href="logout.php">Logout</a></div>
      </div>

      <nav>
        <a href="admin_dashboard.php">Manage Leaves</a>
        <a href="manage_users.php">Manage Users</a>
      </nav>

      <?php
      $result = $conn->query("SELECT l.id, u.username, l.leave_type, l.from_date, l.to_date, l.reason, l.status FROM leaves l JOIN users u ON l.user_id=u.id ORDER BY l.id DESC");
      echo '<table class="table"><tr><th>#</th><th>User</th><th>Type</th><th>From</th><th>To</th><th>Reason</th><th>Status</th><th>Action</th></tr>';
      while($row = $result->fetch_assoc()){
        echo '<tr><td>'.$row['id'].'</td><td>'.$row['username'].'</td><td>'.$row['leave_type'].'</td><td>'.$row['from_date'].'</td><td>'.$row['to_date'].'</td><td>'.$row['reason'].'</td><td>'.$row['status'].'</td>';
        echo '<td class="actions"><a href="process_leave.php?id='.$row['id'].'&status=Approved">Approve</a><a href="process_leave.php?id='.$row['id'].'&status=Rejected">Reject</a></td></tr>';
      }
      echo '</table>';
      ?>
    </div>
  </div>
</body></html>
