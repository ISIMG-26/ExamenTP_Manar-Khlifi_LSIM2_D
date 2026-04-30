<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header('Location: MyPetsie/login.html');
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=mypetsie;charset=utf8", "root", "");

$totalUsers = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalPets  = $pdo->query('SELECT COUNT(*) FROM pets')->fetchColumn();
$available  = $pdo->query('SELECT COUNT(*) FROM pets WHERE status = "available"')->fetchColumn();
$adopted    = $pdo->query('SELECT COUNT(*) FROM pets WHERE status = "adopted"')->fetchColumn();

$recentUsers = $pdo->query('SELECT first_name, last_name, email, created_at FROM users ORDER BY created_at DESC LIMIT 5')->fetchAll();

$recentPets = $pdo->query('SELECT name, species, status, created_at FROM pets ORDER BY created_at DESC LIMIT 5')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard – MyPetsie</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-logo"> MyPetsie</div>
    <nav>
      <a href="dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
      <a href="pets.php"><i class="fa-solid fa-paw"></i> Pets</a>
      <a href="users.php"><i class="fa-solid fa-users"></i> Users</a>
      <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a>
    </nav>
  </div>

  <!-- Main content -->
  <div class="main">

    <div class="topbar">
      <h1>Dashboard</h1>
      <span>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?> </span>
    </div>

    <!-- Stat cards -->
    <div class="stats">
      <div class="stat-card">
        <i class="fa-solid fa-users"></i>
        <div>
          <h2><?= $totalUsers ?></h2>
          <p>Total Users</p>
        </div>
      </div>
      <div class="stat-card">
        <i class="fa-solid fa-paw"></i>
        <div>
          <h2><?= $totalPets ?></h2>
          <p>Total Pets</p>
        </div>
      </div>
      <div class="stat-card green">
        <i class="fa-solid fa-heart"></i>
        <div>
          <h2><?= $available ?></h2>
          <p>Available</p>
        </div>
      </div>
      <div class="stat-card purple">
        <i class="fa-solid fa-house"></i>
        <div>
          <h2><?= $adopted ?></h2>
          <p>Adopted</p>
        </div>
      </div>
    </div>

    <!-- Recent tables -->
    <div class="tables">

      <!--users -->
      <div class="table-box">
        <div class="table-header">
          <h3>Recent Users</h3>
          <a href="users.php">View all</a>
        </div>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Joined</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentUsers as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!--pets -->
      <div class="table-box">
        <div class="table-header">
          <h3>Recent Pets</h3>
          <a href="pets.php">View all</a>
        </div>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Species</th>
              <th>Status</th>
              <th>Added</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentPets as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['name']) ?></td>
              <td><?= ucfirst($p['species']) ?></td>
              <td><span class="badge <?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
              <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>

</body>
</html>