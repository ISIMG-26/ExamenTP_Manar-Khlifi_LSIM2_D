<?php
session_start();

$host   = 'localhost';
$dbname = 'mypetsie';
$user   = 'root';
$pass   = '';

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $firstName = trim($_POST['firstName'] ?? '');
    $lastName  = trim($_POST['lastName']  ?? '');
    $email     = trim($_POST['email']     ?? '');
    $phone     = trim($_POST['phone']     ?? '');
    $password  = $_POST['password']       ?? '';
    if (!$firstName || !$lastName || !$email || !$phone || !$password) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "This email is already registered.";
        } else {
            $pdo->prepare('INSERT INTO users (first_name, last_name, email, phone, password, created_at) VALUES (?, ?, ?, ?, ?, NOW())')
                ->execute([
                    $firstName,
                    $lastName,
                    $email,
                    $phone,
                    password_hash($password, PASSWORD_BCRYPT)
                ]);

            header('Location: HomePage.html');
            exit;
        }
    }
}
?>