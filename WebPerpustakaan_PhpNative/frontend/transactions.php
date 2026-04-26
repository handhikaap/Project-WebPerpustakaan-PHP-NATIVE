<?php
require "../backend/transactions_handler.php";
?>

<link rel="stylesheet" href="css/transactions.css">

<div class="row">
  <!-- Form Peminjaman -->
  <div class="col-md-5">
    <div class="card-dashboard">
      <h4><i class="fa fa-book-reader me-2 text-success"></i> Form Peminjaman Buku</h4>
      <hr>
      <?php echo $message; ?>
      <form action="transactions.php" method="POST">
        <div class="mb-3">
          <label for="member_id" class="form-label fw-semibold">Pilih Anggota</label>
          <select name="member_id" id="member_id" class="form-select" required>
            <option value="">-- Pilih Anggota --</option>
            <?php foreach ($members as $member): ?>
              <option value="<?php echo $member['id']; ?>">
                <?php echo htmlspecialchars($member['member_name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label for="book_id" class="form-label fw-semibold">Pilih Buku (Hanya tampil yg ada stok)</label>
          <select name="book_id" id="book_id" class="form-select" required>
            <option value="">-- Pilih Buku --</option>
            <?php foreach ($books as $book): ?>
              <?php if ($book['stock'] > 0): ?>
                <option value="<?php echo $book['id']; ?>">
                  <?php echo htmlspecialchars($book['title']); ?> (Stok: <?php echo $book['stock']; ?>)
                </option>
              <?php endif; ?>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" name="borrow_book" class="btn btn-success w-100 py-2">
          <i class="fa fa-check me-1"></i> Pinjam Buku
        </button>
      </form>
    </div>
  </div>

  <!-- Riwayat Peminjaman -->
  <div class="col-md-7">
    <div class="card-dashboard">
      <h4><i class="fa fa-history me-2 text-success"></i> Riwayat Peminjaman</h4>
      <hr>

      <div class="filter-buttons">
        <button class="btn btn-outline-success active" data-filter="all">Semua</button>
        <button class="btn btn-outline-warning" data-filter="borrowed">Dipinjam</button>
        <button class="btn btn-outline-success" data-filter="returned">Dikembalikan</button>
      </div>

      <?php if (!empty($borrowed_list)): ?>
      <div class="timeline">
        <?php foreach ($borrowed_list as $borrow): ?>
        <div class="timeline-item" 
             data-status="<?php echo $borrow['status']; ?>"
             data-member="<?php echo htmlspecialchars($borrow['member_name'] ?? 'Anggota #' . $borrow['member_id']); ?>"
             data-book="<?php echo htmlspecialchars($borrow['title'] ?? 'Buku #' . $borrow['book_id']); ?>"
             data-date="<?php echo $borrow['borrow_date']; ?>"
             data-statusname="<?php echo $borrow['status']; ?>"
             data-id="<?php echo $borrow['id']; ?>">

          <div class="timeline-content">
            <h6><i class="fa fa-user text-success"></i> 
              <?php echo htmlspecialchars($borrow['member_name'] ?? 'Anggota #' . $borrow['member_id']); ?>
              meminjam <i class="fa fa-book text-primary"></i> 
              <?php echo htmlspecialchars($borrow['title'] ?? 'Buku #' . $borrow['book_id']); ?>
            </h6>
            <small><i class="fa fa-calendar-alt"></i> <?php echo $borrow['borrow_date']; ?></small>
            <div class="mt-2">
              <span class="badge bg-<?php echo ($borrow['status'] == 'borrowed' ? 'warning' : 'success'); ?>">
                <?php echo $borrow['status']; ?>
              </span>
              <a href="transactions.php?delete_transaction=<?php echo $borrow['id']; ?>" 
                 class="btn btn-sm btn-outline-danger float-end"
                 onclick="return confirm('Yakin ingin menghapus riwayat ini? Stok buku akan dikembalikan jika statusnya \'borrowed\'.');">
                 <i class="fa fa-trash"></i>
              </a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
        <p class="text-muted fst-italic">Belum ada transaksi peminjaman.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fa fa-info-circle"></i> Detail Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>ID Transaksi:</strong> <span id="detail_id"></span></p>
        <p><strong>Nama Anggota:</strong> <span id="detail_member"></span></p>
        <p><strong>Judul Buku:</strong> <span id="detail_book"></span></p>
        <p><strong>Tanggal Pinjam:</strong> <span id="detail_date"></span></p>
        <p><strong>Status:</strong> <span id="detail_status"></span></p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const buttons = document.querySelectorAll('.filter-buttons .btn');
  const items = document.querySelectorAll('.timeline-item');

  // Filter tombol
  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      buttons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.getAttribute('data-filter');

      items.forEach(item => {
        if (filter === 'all' || item.getAttribute('data-status') === filter) {
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });

  // Modal detail
  const modal = new bootstrap.Modal(document.getElementById('detailModal'));
  items.forEach(item => {
    item.addEventListener('click', function() {
      document.getElementById('detail_id').textContent = this.dataset.id;
      document.getElementById('detail_member').textContent = this.dataset.member;
      document.getElementById('detail_book').textContent = this.dataset.book;
      document.getElementById('detail_date').textContent = this.dataset.date;
      document.getElementById('detail_status').textContent = this.dataset.statusname;
      modal.show();
    });
  });
});
</script>

<?php include 'footer.php'; ?>
