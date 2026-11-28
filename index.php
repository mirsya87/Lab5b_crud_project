<?php
require_once 'auth.php';
require_once 'db.php';

$stmt = $pdo->query('SELECT matric, name, role FROM users ORDER BY matric');
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List - Lab 5b</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container wide">
    <div class="topbar">
        <div>
            <h1>User Management</h1>
            <p>Welcome, <?= htmlspecialchars($_SESSION['name']) ?>.</p>
        </div>
        <a class="button secondary" href="logout.php">Logout</a>
    </div>

    <?php if (isset($_GET['updated'])): ?>
        <p class="alert success">User information updated successfully.</p>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
        <p class="alert success">User deleted successfully.</p>
    <?php endif; ?>

    <table>
        <thead>
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!$users): ?>
            <tr><td colspan="4">No users found.</td></tr>
        <?php else: ?>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['matric']) ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td class="actions">
                        <a href="edit.php?matric=<?= urlencode($user['matric']) ?>">Update</a>
                        <form method="POST" action="delete.php"
                              onsubmit="return confirm('Are you sure you want to delete this user?');">
                            <input type="hidden" name="matric"
                                   value="<?= htmlspecialchars($user['matric']) ?>">
                            <button type="submit" class="link-button danger-link">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
