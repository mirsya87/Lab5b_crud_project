<?php
require_once 'auth.php';
require_once 'db.php';

$matric = $_GET['matric'] ?? $_POST['matric'] ?? '';
$error = '';

$stmt = $pdo->prepare('SELECT matric, name, role FROM users WHERE matric = ?');
$stmt->execute([$matric]);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(404);
    exit('User not found. <a href="index.php">Return to user list</a>.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $role = $_POST['role'] ?? '';

    if ($name === '' || strlen($name) > 100) {
        $error = 'Please enter a name (maximum 100 characters).';
    } elseif (!in_array($role, ['student', 'lecturer'], true)) {
        $error = 'Please select a valid access level.';
    } else {
        $update = $pdo->prepare('UPDATE users SET name = ?, role = ? WHERE matric = ?');
        $update->execute([$name, $role, $matric]);
        header('Location: index.php?updated=1');
        exit;
    }

    $user['name'] = $name;
    $user['role'] = $role;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User - Lab 5b</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container small">
    <h1>Update User</h1>

    <?php if ($error !== ''): ?>
        <p class="alert error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="edit.php">
        <input type="hidden" name="matric" value="<?= htmlspecialchars($user['matric']) ?>">

        <label for="matric_display">Matric:</label>
        <input type="text" id="matric_display"
               value="<?= htmlspecialchars($user['matric']) ?>" disabled>

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" maxlength="100"
               value="<?= htmlspecialchars($user['name']) ?>" required>

        <label for="role">Access Level:</label>
        <select id="role" name="role" required>
            <option value="student" <?= $user['role'] === 'student' ? 'selected' : '' ?>>student</option>
            <option value="lecturer" <?= $user['role'] === 'lecturer' ? 'selected' : '' ?>>lecturer</option>
        </select>

        <button type="submit">Update</button>
        <a class="button secondary" href="index.php">Cancel</a>
    </form>
</div>
</body>
</html>
