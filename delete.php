<?php
require_once 'auth.php';
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$matric = $_POST['matric'] ?? '';
if ($matric !== '') {
    // Prevent accidentally deleting the account currently being used.
    if ($matric === $_SESSION['matric']) {
        exit('You cannot delete the account currently logged in. <a href="index.php">Go back</a>.');
    }

    $stmt = $pdo->prepare('DELETE FROM users WHERE matric = ?');
    $stmt->execute([$matric]);
}

header('Location: index.php?deleted=1');
exit;
