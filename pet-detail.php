<?php
session_start();

$pdo = new PDO("mysql:host=localhost;dbname=mypetsie;charset=utf8", "root", "");
$id   = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM pets WHERE id = ?');
$stmt->execute([$id]);
$pet  = $stmt->fetch();

if (!$pet) {
    header('Location: HomePage.html');
    exit;
}

// Check if this pet is already favorited by the user
$isFav = false;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare('SELECT id FROM favorites WHERE user_id = ? AND pet_id = ?');
    $stmt->execute([$_SESSION['user_id'], $pet['id']]);
    $isFav = (bool)$stmt->fetch();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.html');
        exit;
    }

    if ($_POST['action'] === 'favorite') {
        $pdo->prepare('INSERT IGNORE INTO favorites (user_id, pet_id) VALUES (?, ?)')
            ->execute([$_SESSION['user_id'], $pet['id']]);
    } elseif ($_POST['action'] === 'unfavorite') {
        $pdo->prepare('DELETE FROM favorites WHERE user_id = ? AND pet_id = ?')
            ->execute([$_SESSION['user_id'], $pet['id']]);
    }

    header("Location: pet-detail.php?id={$pet['id']}");
    exit;
}
$icons = [
    'cat'   => 'fa-cat',
    'dog'   => 'fa-dog',
    'bird'  => 'fa-crow',
    'fish'  => 'fa-fish',
    'other' => 'fa-paw',
];
$icon = $icons[$pet['species']] ?? 'fa-paw';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pet['name']) ?> – MyPetsie</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="css/pet-detail.css">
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
    <?php if (isset($_SESSION['user_id'])): ?>
      <div style="display:flex; gap:12px; align-items:center;">
        <a href="favorites.php" class="btn-outline"><i class="fa-solid fa-heart"></i> Favorites</a>
        <a href="logout.php" class="btn-outline">Log Out</a>
      </div>
    <?php else: ?>
      <a href="login.html" class="btn-purple">Log In</a>
    <?php endif; ?>
  </header>
  <div class="back">
    <a href="pets.php?species=<?= $pet['species'] ?>">
      <i class="fa-solid fa-arrow-left"></i> Back to <?= ucfirst($pet['species']) ?>s
    </a>
  </div>
  <main class="detail-wrapper">
    <div class="detail-image">
      <?php if ($pet['image_url']): ?>
        <img src="<?= htmlspecialchars($pet['image_url']) ?>" alt="<?= htmlspecialchars($pet['name']) ?>">
      <?php else: ?>
        <div class="no-img"><i class="fa-solid <?= $icon ?>"></i></div>
      <?php endif; ?>
    </div>
    <div class="detail-info">

      <div class="detail-top">
        <h1><?= htmlspecialchars($pet['name']) ?></h1>
        <span class="badge <?= $pet['status'] ?>"><?= ucfirst($pet['status']) ?></span>
      </div>

      <div class="detail-meta">
        <div class="meta-item">
          <i class="fa-solid <?= $icon ?>"></i>
          <span><?= ucfirst($pet['species']) ?></span>
        </div>
        <?php if ($pet['breed']): ?>
        <div class="meta-item">
          <i class="fa-solid fa-dna"></i>
          <span><?= htmlspecialchars($pet['breed']) ?></span>
        </div>
        <?php endif; ?>
        <?php if ($pet['age']): ?>
        <div class="meta-item">
          <i class="fa-solid fa-cake-candles"></i>
          <span><?= $pet['age'] ?> year<?= $pet['age'] > 1 ? 's' : '' ?> old</span>
        </div>
        <?php endif; ?>
        <?php if ($pet['gender']): ?>
        <div class="meta-item">
          <i class="fa-solid fa-venus-mars"></i>
          <span><?= ucfirst($pet['gender']) ?></span>
        </div>
        <?php endif; ?>
      </div>

      <?php if ($pet['description']): ?>
        <div class="detail-desc">
          <h3>About <?= htmlspecialchars($pet['name']) ?></h3>
          <p><?= nl2br(htmlspecialchars($pet['description'])) ?></p>
        </div>
      <?php endif; ?>

      <div class="detail-actions">
        <?php if ($pet['status'] === 'available'): ?>
          <form method="POST">
            <input type="hidden" name="action" value="<?= $isFav ? 'unfavorite' : 'favorite' ?>">
            <button type="submit" class="<?= $isFav ? 'btn-fav active' : 'btn-fav' ?>">
              <i class="fa-<?= $isFav ? 'solid' : 'regular' ?> fa-heart"></i>
              <?= $isFav ? 'Saved' : 'Save' ?>
            </button>
          </form>
          <a href="mailto:mypetsie@gmail.com?subject=Adoption request for <?= urlencode($pet['name']) ?>" class="btn-adopt">
            <i class="fa-solid fa-paw"></i> Adopt Me
          </a>
        <?php else: ?>
          <p class="not-available">This pet is no longer available for adoption.</p>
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