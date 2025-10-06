<?php
require 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $motor = trim($_POST['motor'] ?? '');
    $start_date = trim($_POST['start_date'] ?? '');
    $duration_days = intval($_POST['duration_days'] ?? 1);
    $note = trim($_POST['note'] ?? '');

    if (!$name || !$email || !$motor || !$start_date || $duration_days < 1) {
        $_SESSION['flash_error'] = 'Mohon isi semua field wajib.';
        header('Location: produk.php');
        exit;
    }
    try {
        $stmt = $pdo->prepare('INSERT INTO bookings (name,email,phone,motor,start_date,duration_days,note) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name,$email,$phone,$motor,$start_date,$duration_days,$note]);
        $_SESSION['flash_success'] = 'Booking berhasil dikirim. Kami akan menghubungi Anda.';
        header('Location: produk.php');
        exit;
    } catch (Exception $e) {
        $_SESSION['flash_error'] = 'Terjadi kesalahan: '.$e->getMessage();
        header('Location: produk.php');
        exit;
    }
} else {
    header('Location: produk.php');
    exit;
}
