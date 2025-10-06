<?php
require '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) { header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM messages WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: dashboard.php');
exit;
