<?php
require_once '../backend/members_handler.php';
?>

<link rel="stylesheet" href="css/members.css">

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2><i class="fa fa-id-card me-2 text-success"></i> Daftar Anggota Perpustakaan</h2>
  <button type="button" class="btn btn-success px-4" data-bs-toggle="modal" data-bs-target="#memberModal">
    <i class="fa fa-user-plus me-1"></i> Tambah Anggota
  </button>
</div>

<?php echo $message; ?>

<!-- Statistik -->
<div class="stats-section">
  <div class="stat-box">
    <i class="fa fa-users"></i>
    <h5><?= count($members); ?> Anggota Terdaftar</h5>
    <p>Jumlah total anggota yang aktif di perpustakaan.</p>
  </div>
  <div class="stat-box">
    <i class="fa fa-book"></i>
    <h5>127 Buku Dipinjam</h5>
    <p>Rekap cepat total buku yang sedang dipinjam.</p>
  </div>
  <div class="stat-box">
    <i class="fa fa-calendar-check"></i>
    <h5>12 Bergabung Bulan Ini</h5>
    <p>Anggota baru yang bergabung di bulan ini.</p>
  </div>
</div>

<!-- Grid Anggota -->
<div class="member-grid">
  <?php foreach ($members as $member): ?>
  <div class="member-card">
    <div class="member-content">
      <div class="member-avatar">
        <i class="fa fa-user"></i>
      </div>
      <div class="member-name"><?php echo htmlspecialchars($member['member_name']); ?></div>
      <div class="member-email"><?php echo htmlspecialchars($member['email']); ?></div>
      <div class="member-date"><i class="fa fa-calendar"></i> <?php echo $member['join_date']; ?></div>
      <div class="member-actions">
        <button type="button" class="btn btn-warning btn-sm edit-btn" 
                data-bs-toggle="modal" data-bs-target="#memberModal"
                data-id="<?php echo $member['id']; ?>"
                data-name="<?php echo htmlspecialchars($member['member_name']); ?>"
                data-email="<?php echo htmlspecialchars($member['email']); ?>"
                data-join="<?php echo $member['join_date']; ?>">
            <i class="fa fa-edit"></i> Edit
        </button>
        <a href="members.php?delete=<?php echo $member['id']; ?>" class="btn btn-danger btn-sm" 
           onclick="return confirm('Yakin ingin menghapus anggota ini?');">
            <i class="fa fa-trash"></i> Hapus
        </a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Info Section -->
<div class="info-section mt-5">
  <div class="row g-4">
    <div class="col-md-6">
      <div class="info-card">
        <h4><i class="fa fa-newspaper me-2 text-success"></i> Berita Perpustakaan</h4>
        <p>📢 “Bulan Buku Nasional” akan diselenggarakan mulai 15 November! Ajak temanmu untuk ikut lomba membaca cepat dan dapatkan voucher buku menarik 🎁.</p>
        <p>📚 Koleksi baru telah tiba! Kini tersedia buku-buku fiksi dan nonfiksi terbaru dari penulis Indonesia populer.</p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="info-card">
        <h4><i class="fa fa-lightbulb me-2 text-warning"></i> Tips Membaca Efektif</h4>
        <p>🕒 Atur waktu membaca 30 menit setiap hari.<br>
        📖 Gunakan metode “SQ3R” — Survey, Question, Read, Recite, Review.<br>
        💡 Catat poin penting untuk memperdalam pemahamanmu.</p>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="memberModal" tabindex="-1" aria-labelledby="memberModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="memberModalLabel">Form Anggota</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="members.php" method="POST">
        <div class="modal-body">
          <input type="hidden" name="member_id" id="member_id">
          <div class="mb-3">
            <label for="member_name" class="form-label fw-bold">Nama Anggota</label>
            <input type="text" class="form-control" id="member_name" name="member_name" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label fw-bold">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="join_date" class="form-label fw-bold">Tanggal Bergabung</label>
            <input type="date" class="form-control" id="join_date" name="join_date" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="save_member" class="btn btn-success">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var memberModal = document.getElementById('memberModal');
  memberModal.addEventListener('show.bs.modal', function(event) {
    var button = event.relatedTarget;
    var id = button.getAttribute('data-id');
    var modalTitle = memberModal.querySelector('.modal-title');
    var form = memberModal.querySelector('form');
    var memberIdInput = memberModal.querySelector('#member_id');
    var nameInput = memberModal.querySelector('#member_name');
    var emailInput = memberModal.querySelector('#email');
    var joinDateInput = memberModal.querySelector('#join_date');

    if (id) {
      modalTitle.textContent = 'Edit Anggota';
      memberIdInput.value = id;
      nameInput.value = button.getAttribute('data-name');
      emailInput.value = button.getAttribute('data-email');
      joinDateInput.value = button.getAttribute('data-join');
    } else {
      modalTitle.textContent = 'Tambah Anggota Baru';
      form.reset();
      memberIdInput.value = '';
    }
  });
});
</script>
