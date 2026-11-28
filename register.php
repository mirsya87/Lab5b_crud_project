<?php
require_once 'db.php';

$message = '';
$matric = '';
$name = '';
$role = 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric = strtoupper(trim($_POST['matric'] ?? ''));
    $name = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';

    if ($matric === '' || $name === '' || $password === '') {
        $message = 'Please complete all fields.';
    } elseif (strlen($matric) > 10 || strlen($name) > 100) {
        $message = 'Matric must be at most 10 characters and name at most 100 characters.';
    } elseif (!in_array($role, ['student', 'lecturer'], true)) {
        $message = 'Please select a valid role.';
    } else {
        $check = $pdo->prepare('SELECT matric FROM users WHERE matric = ?');
        $check->execute([$matric]);

        if ($check->fetch()) {
            $message = 'This matric number is already registered.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare(
                'INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)'
            );
            $insert->execute([$matric, $name, $hashedPassword, $role]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Lab 5b</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container small">
    <h1>Registration</h1>

    <?php if ($message !== ''): ?>
        <p class="alert error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <label for="matric">Matric:</label>
        <input type="text" id="matric" name="matric" maxlength="10"
               value="<?= htmlspecialchars($matric) ?>" required>

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" maxlength="100"
               value="<?= htmlspecialchars($name) ?>" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="role">Role:</label>
        <select id="role" name="role" required>
            <option value="">Please select</option>
            <option value="student" <?= $role === 'student' ? 'selected' : '' ?>>student</option>
            <option value="lecturer" <?= $role === 'lecturer' ? 'selected' : '' ?>>lecturer</option>
        </select>

        <button type="submit">Submit</button>
    </form>

    <p>Already registered? <a href="login.php">Login here</a>.</p>
</div>
</body>
</html>
