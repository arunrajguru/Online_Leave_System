<?php
session_start();
include 'db_connect.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!='employee'){ header('Location:index.html'); exit; }
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Employee Dashboard</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <div class="container">
    <div class="card">
      <div class="topbar">
        <h2>Employee Dashboard</h2>
        <div>Welcome, <?php echo $_SESSION['username']; ?> | <a href="logout.php">Logout</a></div>
      </div>

      <nav>
        <a href="apply_leave.php">Apply Leave</a>
        <a href="view_leave.php">View Leave History</a>
      </nav>

      <p class="muted">Use the menu above to apply for leave or view your leave history.</p>
    </div>
  </div>
</body></html>
