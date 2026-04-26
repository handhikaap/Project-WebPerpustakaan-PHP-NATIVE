<?php
require "../backend/books_handler.php";
?>

<link rel="stylesheet" href="css/books.css">
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-success"><i class="bi bi-journal-bookmark"></i> Daftar Buku</h2>
    <button type="button" class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#bookModal">
        <i class="bi bi-plus-circle"></i> Tambah Buku
    </button>
</div>

<?php if (!empty($message)) echo $message; ?>

<!-- Statistik Buku -->
<div class="stats-section">
  <div class="stat-box">
    <i class="bi bi-book"></i>
    <h5><?= count($books); ?> Buku Terdaftar</h5>
    <p>Total koleksi dalam sistem perpustakaan.</p>
  </div>
  <div class="stat-box">
    <i class="bi bi-box-seam"></i>
    <h5>
      <?= array_sum(array_column($books, 'stock')); ?> Buku Tersedia
    </h5>
    <p>Jumlah stok buku aktif di rak perpustakaan.</p>
  </div>
  <div class="stat-box">
    <i class="bi bi-star"></i>
    <h5>5 Buku Paling Populer</h5>
    <p>Buku yang paling sering dipinjam bulan ini.</p>
  </div>
</div>

<!-- Tampilan Buku -->
<div class="row g-4">
    <?php if (!empty($books)): ?>
        <?php foreach ($books as $book): ?>
        <div class="col-md-4 col-lg-3">
            <div class="book-card h-100">
                <div class="book-icon mb-2">
                    <i class="bi bi-book-half"></i>
                </div>
                <div class="book-info">
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($book['title']); ?></h5>
                    <p class="text-muted mb-1"><i class="bi bi-person"></i> <?= htmlspecialchars($book['author']); ?></p>
                    <span class="badge bg-light text-success border border-success">
                        Stok: <?= $book['stock']; ?>
                    </span>
                </div>
                <div class="book-actions mt-3 d-flex justify-content-between">
                    <button type="button" 
                        class="btn btn-warning btn-sm edit-btn" 
                        data-bs-toggle="modal" 
                        data-bs-target="#bookModal"
                        data-id="<?= $book['id']; ?>"
                        data-title="<?= htmlspecialchars($book['title']); ?>"
                        data-author="<?= htmlspecialchars($book['author']); ?>"
                        data-stock="<?= $book['stock']; ?>">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <a href="books.php?delete=<?= $book['id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus buku ini?');">
                        <i class="bi bi-trash"></i> Hapus
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <p class="text-muted">Belum ada buku yang terdaftar.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Seksi Tambahan -->
<div class="extra-section mt-5">
  <div class="row g-4">
    <div class="col-md-6">
      <div class="info-card">
        <h4><i class="bi bi-megaphone text-success"></i> Berita Perpustakaan</h4>
        <p>📢 Minggu ini hadir program “Tukar Buku Bekas”! Bawa buku yang sudah kamu baca dan tukar dengan koleksi baru. Berlaku sampai 25 November.</p>
        <p>🎉 Perpustakaan kini menyediakan e-Book gratis yang bisa diakses langsung dari komputer ruang baca!</p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="info-card book-list">
        <h4><i class="bi bi-lightbulb text-warning"></i> Rekomendasi Buku Populer</h4>
        <ul>
          <li>📗 *Filosofi Teras* — Henry Manampiring</li>
          <li>📘 *Laskar Pelangi* — Andrea Hirata</li>
          <li>📕 *Rich Dad Poor Dad* — Robert Kiyosaki</li>
          <li>📙 *Atomic Habits* — James Clear</li>
          <li>📒 *Negeri 5 Menara* — Ahmad Fuadi</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah/Edit Buku -->
<div class="modal fade" id="bookModal" tabindex="-1" aria-labelledby="bookModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="bookModalLabel">Form Buku</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="books.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="book_id" id="book_id">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold">Judul Buku</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label fw-bold">Penulis</label>
                        <input type="text" class="form-control" id="author" name="author" required>
                    </div>
                    <div class="mb-3">
                        <label for="stock" class="form-label fw-bold">Stok</label>
                        <input type="number" class="form-control" id="stock" name="stock" required min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="save_book" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var bookModal = document.getElementById('bookModal');
    bookModal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        var modalTitle = bookModal.querySelector('.modal-title');
        var form = bookModal.querySelector('form');
        var bookIdInput = bookModal.querySelector('#book_id');
        var titleInput = bookModal.querySelector('#title');
        var authorInput = bookModal.querySelector('#author');
        var stockInput = bookModal.querySelector('#stock');

        var id = button.getAttribute('data-id');
        if (id) {
            modalTitle.textContent = 'Edit Buku';
            bookIdInput.value = id;
            titleInput.value = button.getAttribute('data-title');
            authorInput.value = button.getAttribute('data-author');
            stockInput.value = button.getAttribute('data-stock');
        } else {
            modalTitle.textContent = 'Tambah Buku Baru';
            form.reset();
            bookIdInput.value = '';
        }
    });
});
</script>
