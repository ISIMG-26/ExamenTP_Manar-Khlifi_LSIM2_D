<?php
session_start();

$pdo = new PDO("mysql:host=localhost;dbname=mypetsie;charset=utf8", "root", "");
$species = $_GET['species'] ?? '';
$allowed = ['cat', 'dog', 'bird', 'fish', 'other'];

if (!in_array($species, $allowed)) {
  header('Location: HomePage.html');
  exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pet_id'])) {
  if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
  }

  $pet_id  = (int)$_POST['pet_id'];
  $user_id = $_SESSION['user_id'];
  $stmt = $pdo->prepare('SELECT id FROM favorites WHERE user_id = ? AND pet_id = ?');
  $stmt->execute([$user_id, $pet_id]);

  if ($stmt->fetch()) {
    $pdo->prepare('DELETE FROM favorites WHERE user_id = ? AND pet_id = ?')
      ->execute([$user_id, $pet_id]);
  } else{
    $pdo->prepare('INSERT INTO favorites (user_id, pet_id) VALUES (?, ?)')
      ->execute([$user_id, $pet_id]);
  }
  header("Location: pets.php?species=$species");
  exit;
}

// Fetch pets of this species
$stmt = $pdo->prepare('SELECT * FROM pets WHERE species = ? AND status = "available" ORDER BY created_at DESC');
$stmt->execute([$species]);
$pets = $stmt->fetchAll();

// Fetch user's favorited pet IDs
$favoritedIds = [];
if (isset($_SESSION['user_id'])) {
  $stmt = $pdo->prepare('SELECT pet_id FROM favorites WHERE user_id = ?');
  $stmt->execute([$_SESSION['user_id']]);
  $favoritedIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Species info
$info = [
  'cat'   => ['title' => 'Cats',   'icon' => 'fa-cat'],
  'dog'   => ['title' => 'Dogs',   'icon' => 'fa-dog'],
  'bird'  => ['title' => 'Birds',  'icon' => 'fa-crow'],
  'fish'  => ['title' => 'Fish',   'icon' => 'fa-fish'],
  'other' => ['title' => 'Others', 'icon' => 'fa-paw'],
];

$title = $info[$species]['title'];
$icon  = $info[$species]['icon'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?> – MyPetsie</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="css/pets.css">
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
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="favorites.php" class="btn-outline"><i class="fa-solid fa-heart"></i> Favorites</a>
      <a href="logout.php" class="btn-outline">Log Out</a>
    <?php else: ?>
      <a href="login.html" class="btn-purple">Log In</a>
    <?php endif; ?>
  </header>
  <div class="page-title">
    <i class="fa-solid <?= $icon ?>"></i>
    <h1><?= $title ?> for Adoption</h1>
    <p><?= count($pets) ?> available</p>
  </div>
  <main class="cards-wrapper">
    <?php if (empty($pets)): ?>
      <p class="empty">No <?= strtolower($title) ?> available right now. Check back soon!</p>
    <?php else: ?>
      <?php foreach ($pets as $pet): ?>
        <?php $isFav = in_array($pet['id'], $favoritedIds); ?>
        <div class="pet-card">
          <?php if ($pet['image_url']): ?>
            <img src="<?= htmlspecialchars($pet['image_url']) ?>" alt="<?= htmlspecialchars($pet['name']) ?>">
          <?php else: ?>
            <div class="no-img"><i class="fa-solid <?= $icon ?>"></i></div>
          <?php endif; ?>

          <form method="POST" action="pets.php?species=<?= $species ?>">
            <input type="hidden" name="pet_id" value="<?= $pet['id'] ?>">
            <button type="submit" class="fav-btn" ...>
              <i class="fa-<?= $isFav ? 'solid' : 'regular' ?> fa-heart ..."></i>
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
            <a href="pet-detail.php?id=<?= $pet['id'] ?>" class="adopt-btn">Adopt Me </a>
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
  </footer>

</body>

</html>