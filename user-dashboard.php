<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=mypetsie;charset=utf8", "root", "");


$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();


$stmt = $pdo->prepare('SELECT COUNT(*) FROM favorites WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$favCount = $stmt->fetchColumn();
$stmt = $pdo->prepare('
    SELECT pets.*
    FROM pets
    JOIN favorites ON pets.id = favorites.pet_id
    WHERE favorites.user_id = ?
    ORDER BY favorites.created_at DESC
    LIMIT 3
');
$stmt->execute([$_SESSION['user_id']]);
$favPets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Dashboard – MyPetsie</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

  
  <header>
    <a href="HomePage.html"><img src="Logo.png" alt="logo" style="height: 120px;"></a>
    <nav>
      <a href="pets.php?species=cat">Cats</a>
      <a href="pets.php?species=dog">Dogs</a>
      <a href="pets.php?species=bird">Birds</a>
      <a href="pets.php?species=fish">Fish</a>
      <a href="pets.php?species=other">Others</a>
    </nav>
    <div class="header-right">
      <a href="favorites.php" class="btn-outline"><i class="fa-solid fa-heart"></i> Favorites</a>
      <a href="logout.php" class="btn-outline">Log Out</a>
    </div>
  </header>

  <main class="dashboard-wrapper">

    <div class="welcome-banner">
      <div>
        <h1>Hello, <?= htmlspecialchars($user['first_name']) ?> ! </h1>
      </div>
    </div>

    <div class="stats">

      <div class="stat-card">
        <i class="fa-solid fa-heart"></i>
        <div>
          <h2><?= $favCount ?></h2>
          <p>Saved Favorites</p>
        </div>
      </div>

      <div class="stat-card green">
        <i class="fa-solid fa-paw"></i>
        <div>
          <h2><?= $pdo->query('SELECT COUNT(*) FROM pets WHERE status = "available"')->fetchColumn() ?></h2>
          <p>Pets Available</p>
        </div>
      </div>

      <div class="stat-card purple">
        <i class="fa-solid fa-user"></i>
        <div>
          <h2><?= date('d M Y', strtotime($user['created_at'])) ?></h2>
          <p>Member Since</p>
        </div>
      </div>

    </div>

    <div class="dashboard-grid">

      <div class="box">
        <div class="box-header">
          <h3><i class="fa-solid fa-user"></i> My Account</h3>
        </div>
        <div class="info-list">
          <div class="info-row">
            <span class="label">First Name</span>
            <span><?= htmlspecialchars($user['first_name']) ?></span>
          </div>
          <div class="info-row">
            <span class="label">Last Name</span>
            <span><?= htmlspecialchars($user['last_name']) ?></span>
          </div>
          <div class="info-row">
            <span class="label">Email</span>
            <span><?= htmlspecialchars($user['email']) ?></span>
          </div>
          <div class="info-row">
            <span class="label">Phone</span>
            <span><?= htmlspecialchars($user['phone']) ?></span>
          </div>
        </div>
      </div>

      <div class="box">
        <div class="box-header">
          <h3><i class="fa-solid fa-heart"></i> Recent Favorites</h3>
          <a href="favorites.php" class="btn-small">View all</a>
        </div>

        <?php if (empty($favPets)): ?>
          <p class="empty">You haven't found a potential bestie yet.</p>
        <?php else: ?>
          <div class="fav-list">
            <?php foreach ($favPets as $pet): ?>
              <a href="pet-detail.php?id=<?= $pet['id'] ?>" class="fav-item">
                <?php if ($pet['image_url']): ?>
                  <img src="<?= htmlspecialchars($pet['image_url']) ?>" alt="<?= htmlspecialchars($pet['name']) ?>">
                <?php else: ?>
                  <div class="fav-placeholder"><i class="fa-solid fa-paw"></i></div>
                <?php endif; ?>
                <div>
                  <strong><?= htmlspecialchars($pet['name']) ?></strong>
                  <p><?= ucfirst($pet['species']) ?> &bull; <?= $pet['age'] ?> yrs</p>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

      </div>

    </div>

  </main>

  <footer>
    <p>&copy; 2026 MyPetsie by Manar Khelifi</p>
        <a href="https://www.youtube.com"> <i class="fa-brands fa-youtube"> </i></a>
        <a href="https://instagram.com"><i class="fa-brands fa-instagram"></i> </a>
        <a href="https://www.facebook.com"><i class="fa-brands fa-facebook"></i> </a>
        <a href="https://x.com"><i class="fa-brands fa-twitter"></i> </a>
    </div>
  </footer>

</body>
</html>