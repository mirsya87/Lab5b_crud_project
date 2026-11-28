<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['matric'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric = strtoupper(trim($_POST['matric'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT matric, name, password, role FROM users WHERE matric = ?');
    $stmt->execute([$matric]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['matric'] = $user['matric'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid username or password, try login again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lab 5b</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container small">
    <h1>Login</h1>

    <?php if (isset($_GET['registered'])): ?>
        <p class="alert success">Registration successful. Please log in.</p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p class="alert error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label for="matric">Matric:</label>
        <input type="text" id="matric" name="matric" maxlength="10" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p><a href="register.php">Register</a> here if you have not.</p>
</div>
</body>
</html>
