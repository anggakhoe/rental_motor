<?php
$page_title='Kontak';
include 'includes/header.php';
require 'includes/db.php';

$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $error = 'Nama, email dan pesan wajib diisi.';
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$name, $email, $phone, $subject, $message]);
            $success = 'Terima kasih! Pesan Anda telah terkirim.';
        } catch (Exception $e) {
            $error = 'Terjadi kesalahan saat menyimpan pesan: ' . $e->getMessage();
        }
    }
}
?>

<section class="py-5">
  <div class="row">
    <div class="col-lg-7">
      <h2>Kontak Kami</h2>
      <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>
      <form id="contactForm" method="post" novalidate>
        <div class="mb-3">
          <label class="form-label">Nama *</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Telepon</label>
          <input type="text" name="phone" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Subjek</label>
          <input type="text" name="subject" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Pesan *</label>
          <textarea name="message" rows="6" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
      </form>
    </div>
    <div class="col-lg-5">
      <div class="card p-4 shadow-sm">
        <h6>Alamat</h6>
        <p class="small mb-1">Jl. Contoh No.1, Kota</p>
        <p class="small mb-1">Telp: 0812-3456-7890</p>
        <p class="small mb-0">Email: info@rentalmotor.id</p>
        <hr>
        <h6>Jam Operasional</h6>
        <p class="small mb-0">Senin - Minggu: 08:00 - 20:00</p>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
