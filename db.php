<?php
$host = 'localhost';
$dbname = 'Lab_5b';
$username = 'root';
$dbpassword = ''; // Default XAMPP MySQL password is often empty.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $dbpassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check db.php settings and make sure MySQL is running.');
}
