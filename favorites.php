<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=mypetsie;charset=utf8", "root", "");

// Remove from favorites
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pet_id'])) {
    $pdo->prepare('DELETE FROM favorites WHERE user_id = ? AND pet_id = ?')
        ->execute([$_SESSION['user_id'], $_POST['pet_id']]);
    header('Location: favorites.php');
    exit;
}

$stmt = $pdo->prepare('
    SELECT pets.*
    FROM pets
    JOIN favorites ON pets.id = favorites.pet_id
    WHERE favorites.user_id = ?
    ORDER BY favorites.created_at DESC
');
$stmt->execute([$_SESSION['user_id']]);
$favorites = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Favorites – MyPetsie</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="css/pets.css">
</head>
<body>
  <header>
    <a href="HomePage.html"><img src="Logo.png" alt="logo"></a>
    <nav>
      <a href="pets.php?species=cat">Cats</a>
      <a href="pets.php?species=dog">Dogs</a>
      <a href="pets.php?species=bird">Birds</a>
      <a href="pets.php?species=fish">Fish</a>
      <a href="pets.php?species=other">Others</a>
    </nav>
    <div style="display:flex; gap:12px; align-items:center;">
      <a href="favorites.php" class="btn-outline"><i class="fa-solid fa-heart"></i> Favorites</a>
      <a href="logout.php" class="btn-outline">Log Out</a>
    </div>
  </header>
  <div class="page-title">
    <i class="fa-solid fa-heart"></i>
    <h1>My Favorites</h1>
    <p><?= count($favorites) ?> saved pet<?= count($favorites) !== 1 ? 's' : '' ?></p>
  </div>
  <main class="cards-wrapper">

    <?php if (empty($favorites)): ?>
      <div style="text-align:center; padding:60px 20px; width:100%;">
        <i class="fa-regular fa-heart" style="font-size:3rem; color:#ccc; display:block; margin-bottom:16px;"></i>
        <p style="color:#aaa; font-size:1rem;">You haven't saved any favorites yet.</p>
        <a href="HomePage.html" class="btn-purple" style="margin-top:20px; display:inline-block;">Browse Pets</a>
      </div>

    <?php else: ?>
      <?php foreach ($favorites as $pet): ?>
        <div class="pet-card">
          <?php if ($pet['image_url']): ?>
            <img src="<?= htmlspecialchars($pet['image_url']) ?>" alt="<?= htmlspecialchars($pet['name']) ?>">
          <?php else: ?>
            <div class="no-img"><i class="fa-solid fa-paw"></i></div>
          <?php endif; ?>
          <form method="POST" action="favorites.php">
            <input type="hidden" name="pet_id" value="<?= $pet['id'] ?>">
            <button type="submit" class="fav-btn" title="Remove from favorites">
              <i class="fa-solid fa-heart favorited"></i>
            </button>
          </form>
          <div class="pet-info">
            <h3><?= htmlspecialchars($pet['name']) ?></h3>
            <p>
              <?= htmlspecialchars($pet['breed']) ?>
              &bull; <?= $pet['age'] ?> yrs
              &bull; <?= ucfirst($pet['gender']) ?>
            </p>
            <p class="desc"><?= htmlspecialchars($pet['description']) ?></p>
            <a href="pet-detail.php?id=<?= $pet['id'] ?>" class="adopt-btn">View Details 🐾</a>
          </div>

        </div>
      <?php endforeach; ?>
    <?php endif; ?>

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