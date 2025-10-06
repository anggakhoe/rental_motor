<?php $page_title='Produk & Layanan'; include 'includes/header.php'; ?>
<section class="py-5">
  <h2>Produk &amp; Layanan</h2>
  <p class="text-muted">Pilih motor yang ingin Anda sewa. Klik tombol <strong>Booking</strong> pada motor pilihan.</p>
  <div class="row g-4">
    <?php
    $products = [
      ['name'=>'Honda Beat','price'=>'70.000','img'=>'https://i.pinimg.com/736x/d1/1b/5a/d11b5adde286d1261c2dfa95b6f4ae64.jpg'],
      ['name'=>'Yamaha NMAX','price'=>'150.000','img'=>'https://i.pinimg.com/1200x/8b/b9/e5/8bb9e5f27862ed7ff953ceacd0832268.jpg'],
      ['name'=>'CBR 250 RR','price'=>'90.000','img'=>'https://i.pinimg.com/1200x/b2/9b/11/b29b1100d8ebed3b3fe64afd02b1f213.jpg']
    ];
    foreach($products as $p): ?>
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <img src="<?php echo $p['img']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['name']); ?>">
        <div class="card-body">
          <h5 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h5>
          <p class="card-text small text-muted">Kondisi prima, servis teratur.</p>
          <p class="fw-bold">Rp <?php echo $p['price']; ?> / hari</p>
          <button class="btn btn-outline-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#bookingModal" data-motor="<?php echo htmlspecialchars($p['name']); ?>">Booking</button>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="booking.php">
      <div class="modal-header">
        <h5 class="modal-title">Form Booking</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="motor" id="modalMotor">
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
          <label class="form-label">Tanggal Mulai *</label>
          <input type="date" name="start_date" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Durasi (hari) *</label>
          <input type="number" name="duration_days" class="form-control" min="1" value="1" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Catatan</label>
          <textarea name="note" class="form-control"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Kirim Booking</button>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
