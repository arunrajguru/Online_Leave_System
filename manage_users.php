<?php
session_start();
include 'db_connect.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){ header('Location:index.html'); exit; }
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Manage Users</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <div class="container">
    <div class="card">
      <div class="topbar">
        <h2>Manage Users</h2>
        <div>Welcome, <?php echo $_SESSION['username']; ?> | <a href="logout.php">Logout</a></div>
      </div>

      <?php
      if(isset($_GET['delete'])){
        $id = (int)$_GET['delete'];
        $conn->query("DELETE FROM users WHERE id=$id");
        header('Location: manage_users.php'); exit;
      }

      $res = $conn->query("SELECT id, username, role FROM users ORDER BY id DESC");
      echo '<a class="btn" href="add_user.php">Add User</a>';
      echo '<table class="table"><tr><th>#</th><th>Username</th><th>Role</th><th>Action</th></tr>';
      while($r = $res->fetch_assoc()){
        echo '<tr><td>'.$r['id'].'</td><td>'.$r['username'].'</td><td>'.$r['role'].'</td><td><a href="manage_users.php?delete='.$r['id'].'">Delete</a></td></tr>';
      }
      echo '</table>';
      ?>
    </div>
  </div>
</body></html>
