<?php
require '../includes/config.php';
require '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header('Location: login.php'); exit;
}
// fetch messages & bookings
$msgs = $pdo->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll();
$bookings = $pdo->query('SELECT * FROM bookings ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-light bg-white shadow-sm">
  <div class="container"><a class="navbar-brand" href="#">Admin - RentalMotor</a><div><a href="logout.php" class="btn btn-sm btn-outline-secondary">Logout</a></div></div>
</nav>
<div class="container py-4">
  <h4>Pesan Masuk</h4>
  <table class="table table-striped">
    <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Phone</th><th>Subject</th><th>Pesan</th><th>Tgl</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach($msgs as $m): ?>
      <tr>
        <td><?php echo $m['id']; ?></td>
        <td><?php echo htmlspecialchars($m['name']); ?></td>
        <td><?php echo htmlspecialchars($m['email']); ?></td>
        <td><?php echo htmlspecialchars($m['phone']); ?></td>
        <td><?php echo htmlspecialchars($m['subject']); ?></td>
        <td><?php echo nl2br(htmlspecialchars($m['message'])); ?></td>
        <td><?php echo $m['created_at']; ?></td>
        <td><a href="delete_message.php?id=<?php echo $m['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pesan?')">Hapus</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

  <h4 class="mt-5">Booking</h4>
  <table class="table table-striped">
    <thead><tr><th>#</th><th>Nama</th><th>Motor</th><th>Mulai</th><th>Durasi</th><th>Phone</th><th>Catatan</th><th>Tgl</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach($bookings as $b): ?>
      <tr>
        <td><?php echo $b['id']; ?></td>
        <td><?php echo htmlspecialchars($b['name']); ?></td>
        <td><?php echo htmlspecialchars($b['motor']); ?></td>
        <td><?php echo htmlspecialchars($b['start_date']); ?></td>
        <td><?php echo htmlspecialchars($b['duration_days']); ?> hari</td>
        <td><?php echo htmlspecialchars($b['phone']); ?></td>
        <td><?php echo nl2br(htmlspecialchars($b['note'])); ?></td>
        <td><?php echo $b['created_at']; ?></td>
        <td><a href="delete_booking.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus booking?')">Hapus</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
