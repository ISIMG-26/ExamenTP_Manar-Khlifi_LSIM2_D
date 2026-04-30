<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header('Location: ../login.html');
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=mypetsie;charset=utf8", "root", "");

// Add pet
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add') {
    $pdo->prepare('INSERT INTO pets (name, species, breed, age, gender, description, image_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
        ->execute([
            $_POST['name'],
            $_POST['species'],
            $_POST['breed'],
            $_POST['age'],
            $_POST['gender'],
            $_POST['description'],
            $_POST['image_url'],
            $_POST['status'],
        ]);
    header('Location: pets.php');
    exit;
}

// Delete pet
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete') {
    $pdo->prepare('DELETE FROM pets WHERE id = ?')->execute([$_POST['pet_id']]);
    header('Location: pets.php');
    exit;
}

// Edit pet
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'edit') {
    $pdo->prepare('UPDATE pets SET name=?, species=?, breed=?, age=?, gender=?, description=?, image_url=?, status=? WHERE id=?')
        ->execute([
            $_POST['name'],
            $_POST['species'],
            $_POST['breed'],
            $_POST['age'],
            $_POST['gender'],
            $_POST['description'],
            $_POST['image_url'],
            $_POST['status'],
            $_POST['pet_id'],
        ]);
    header('Location: pets.php');
    exit;
}


$pets = $pdo->query('SELECT * FROM pets ORDER BY created_at DESC')->fetchAll();


$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM pets WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $editing = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Pets – MyPetsie Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

  <div class="sidebar">
    <div class="sidebar-logo"> MyPetsie</div>
    <nav>
      <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
      <a href="pets.php" class="active"><i class="fa-solid fa-paw"></i> Pets</a>
      <a href="users.php"><i class="fa-solid fa-users"></i> Users</a>
      <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a>
    </nav>
  </div>

  <div class="main">
    <div class="topbar">
      <h1><?= $editing ? 'Edit Pet' : 'Manage Pets' ?></h1>
      <?php if (!$editing): ?>
        <button onclick="document.getElementById('addForm').classList.toggle('hidden')" class="btn-purple">
          <i class="fa-solid fa-plus"></i> Add Pet
        </button>
      <?php endif; ?>
    </div>
    <?php if (!$editing): ?>
    <div id="addForm" class="form-box hidden">
      <h3>Add New Pet</h3>
      <form method="POST" action="pets.php">
        <input type="hidden" name="action" value="add">
        <div class="form-row">
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required>
          </div>
          <div class="form-group">
            <label>Species</label>
            <select name="species" required>
              <option value="cat">Cat</option>
              <option value="dog">Dog</option>
              <option value="bird">Bird</option>
              <option value="fish">Fish</option>
              <option value="other">Other</option>
            </select>
          </div>
          <div class="form-group">
            <label>Breed</label>
            <input type="text" name="breed">
          </div>
          <div class="form-group">
            <label>Age (yrs)</label>
            <input type="number" name="age" min="0">
          </div>
          <div class="form-group">
            <label>Gender</label>
            <select name="gender">
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="unknown">Unknown</option>
            </select>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status">
              <option value="available">Available</option>
              <option value="adopted">Adopted</option>
              <option value="pending">Pending</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Image URL</label>
          <input type="text" name="image_url" placeholder="https://...">
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" rows="3"></textarea>
        </div>
        <button type="submit" class="btn-purple">Add Pet</button>
      </form>
    </div>
    <?php endif; ?>

    <!-- Edit form -->
    <?php if ($editing): ?>
    <div class="form-box">
      <h3>Editing: <?= htmlspecialchars($editing['name']) ?></h3>
      <form method="POST" action="pets.php">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="pet_id" value="<?= $editing['id'] ?>">
        <div class="form-row">
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($editing['name']) ?>" required>
          </div>
          <div class="form-group">
            <label>Species</label>
            <select name="species">
              <?php foreach (['cat','dog','bird','fish','other'] as $s): ?>
                <option value="<?= $s ?>" <?= $editing['species'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Breed</label>
            <input type="text" name="breed" value="<?= htmlspecialchars($editing['breed']) ?>">
          </div>
          <div class="form-group">
            <label>Age (yrs)</label>
            <input type="number" name="age" value="<?= $editing['age'] ?>">
          </div>
          <div class="form-group">
            <label>Gender</label>
            <select name="gender">
              <?php foreach (['male','female','unknown'] as $g): ?>
                <option value="<?= $g ?>" <?= $editing['gender'] === $g ? 'selected' : '' ?>><?= ucfirst($g) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status">
              <?php foreach (['available','adopted','pending'] as $st): ?>
                <option value="<?= $st ?>" <?= $editing['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Image URL</label>
          <input type="text" name="image_url" value="<?= htmlspecialchars($editing['image_url']) ?>">
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" rows="3"><?= htmlspecialchars($editing['description']) ?></textarea>
        </div>
        <button type="submit" class="btn-purple">Save Changes</button>
        <a href="pets.php" class="btn-cancel">Cancel</a>
      </form>
    </div>
    <?php endif; ?>

    <!-- Pets table -->
    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Species</th>
            <th>Breed</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pets as $pet): ?>
          <tr>
            <td><?= htmlspecialchars($pet['name']) ?></td>
            <td><?= ucfirst($pet['species']) ?></td>
            <td><?= htmlspecialchars($pet['breed']) ?></td>
            <td><?= $pet['age'] ?></td>
            <td><?= ucfirst($pet['gender']) ?></td>
            <td><span class="badge <?= $pet['status'] ?>"><?= ucfirst($pet['status']) ?></span></td>
            <td class="actions">
              <a href="pets.php?edit=<?= $pet['id'] ?>" class="btn-edit"><i class="fa-solid fa-pen"></i></a>
              <form method="POST" action="pets.php" style="display:inline" onsubmit="return confirm('Delete this pet?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="pet_id" value="<?= $pet['id'] ?>">
                <button type="submit" class="btn-delete"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div>

  <script>
    const url = new URLSearchParams(window.location.search);
    if (url.get('open') === 'add') {
      document.getElementById('addForm').classList.remove('hidden');
    }
  </script>

</body>
</html>