<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['matric'])) {
    header('Location: login.php');
    exit;
}
