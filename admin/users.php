<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header('Location: ../login.html');
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=mypetsie;charset=utf8", "root", "");

// Delete user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete') {
    $pdo->prepare('DELETE FROM users WHERE id = ? AND is_admin = 0')
        ->execute([$_POST['user_id']]);
    header('Location: users.php');
    exit;
}

$users = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Users – MyPetsie Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

  <div class="sidebar">
    <div class="sidebar-logo"> MyPetsie</div>
    <nav>
      <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
      <a href="pets.php"><i class="fa-solid fa-paw"></i> Pets</a>
      <a href="users.php" class="active"><i class="fa-solid fa-users"></i> Users</a>
      <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a>
    </nav>
  </div>

  <div class="main">
    <div class="topbar">
      <h1>Users</h1>
      <span><?= count($users) ?> registered</span>
    </div>

    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['phone']) ?></td>
            <td><span class="badge <?= $u['is_admin'] ? 'admin' : 'available' ?>"><?= $u['is_admin'] ? 'Admin' : 'User' ?></span></td>
            <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
            <td>
              <?php if (!$u['is_admin']): ?>
              <form method="POST" onsubmit="return confirm('Delete this user?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <button type="submit" class="btn-delete"><i class="fa-solid fa-trash"></i></button>
              </form>
              <?php else: ?>
                <span style="color:#ccc; font-size:0.8rem;">Protected</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>