<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: clinic_login.php");
    exit();
}

require_once __DIR__ . '/../config/db_connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM vaccinations WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: vaccinations.php");
    exit();
} else {
    echo "Invalid request.";
}
?>
