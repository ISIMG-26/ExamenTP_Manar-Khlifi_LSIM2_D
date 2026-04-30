<?php
session_start();

$host   = 'localhost';
$dbname = 'mypetsie';
$user   = 'root';
$pass   = '';

$email    = trim($_POST['email']    ?? '');
$password = $_POST['password'] ?? '';

// Basic validation
if (!$email || !$password) {
    die('All fields are required. <a href="login.html">Go back</a>');
}

// Connect
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);

// Find user by email
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

// Check password
if (!$user || !password_verify($password, $user['password'])) {
    die('Incorrect email or password. <a href="login.html">Go back</a>');
}

// Save user info in session
$_SESSION['user_id']   = $user['id'];
$_SESSION['user_name'] = $user['first_name'];
$_SESSION['is_admin']  = $user['is_admin'] ?? 0;

// Redirect based on role
if ($_SESSION['is_admin']) {
    header('Location: admin/dashboard.php');
} else {
    header('Location: user-dashboard.php');
}