<?php
session_start();
$page_title = "Dashboard";
include 'header.php';
?>

<link rel="stylesheet" href="css/dashboard.css">

<div class="dashboard-header text-center fade-in">
    <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['username']); ?> 👋</h1>
    <p>
        Selamat datang di <strong>Sistem Manajemen Perpustakaan Mini</strong><br>
        Kelola koleksi buku, anggota, transaksi, dan nikmati info menarik seputar dunia literasi!
    </p>
</div>

<div class="container fade-in">
    <!-- MENU UTAMA -->
    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card-dashboard">
                <div class="icon-bg">📚</div>
                <h4>Manajemen Buku</h4>
                <p>Kelola koleksi bacaan — tambah, edit, atau hapus buku favoritmu.</p>
                <a href="books.php" class="btn btn-primary w-100 mt-2">Lihat Buku</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-dashboard">
                <div class="icon-bg">👥</div>
                <h4>Manajemen Anggota</h4>
                <p>Pantau data anggota aktif dan riwayat peminjaman mereka.</p>
                <a href="members.php" class="btn btn-primary w-100 mt-2">Lihat Anggota</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-dashboard">
                <div class="icon-bg">📖</div>
                <h4>Transaksi</h4>
                <p>Catat aktivitas peminjaman dan pengembalian buku secara real-time.</p>
                <a href="transactions.php" class="btn btn-success w-100 mt-2">Lihat Transaksi</a>
            </div>
        </div>
    </div>

    <!-- BERITA PERPUSTAKAAN -->
    <div class="mt-5">
        <h3 class="text-center mb-4">📰 Info & Berita Perpustakaan</h3>
        <div class="row g-4">
            <?php
            $news = [
                ["https://picsum.photos/400/200?random=10", "Pojok Baca Digital Hadir!", "Nikmati pengalaman membaca e-book langsung dari komputer perpustakaan.", "Teknologi"],
                ["https://picsum.photos/400/200?random=11", "Peluncuran Buku Baru", "Koleksi terbaru karya penulis lokal kini tersedia di rak utama.", "Buku Baru"],
                ["https://picsum.photos/400/200?random=12", "Workshop Literasi Digital", "Belajar cara mencari referensi ilmiah yang kredibel dan efisien.", "Edukasi"],
                ["https://picsum.photos/400/200?random=13", "Lomba Baca Puisi", "Ekspresikan kreativitasmu melalui kata-kata di panggung puisi!", "Event"],
                ["https://picsum.photos/400/200?random=14", "Program Donasi Buku", "Sumbangkan buku bekasmu untuk memperkaya koleksi kami.", "Sosial"],
                ["https://picsum.photos/400/200?random=15", "Zona Tenang Baru", "Kini tersedia ruang baca senyap di lantai dua untuk fokus maksimal.", "Fasilitas"]
            ];
            foreach ($news as $n): ?>
                <div class="col-md-4">
                    <div class="info-card">
                        <img src="<?= $n[0]; ?>" class="news-img">
                        <h5><?= $n[1]; ?></h5>
                        <p><?= $n[2]; ?></p>
                        <span class="badge-green"><?= $n[3]; ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- BUKU POPULER -->
    <div class="mt-5">
        <h3 class="text-center mb-4">🔥 Buku Paling Populer Minggu Ini</h3>
        <div class="row g-4">
            <?php
            $books = [
                ["cover1.jpg", "Laskar Pelangi", "Andrea Hirata"],
                ["cover2.jpg", "Bumi Manusia", "Pramoedya A. Toer"],
                ["cover3.jpg", "Filosofi Teras", "Henry Manampiring"],
                ["cover4.jpg", "Negeri 5 Menara", "Ahmad Fuadi"]
            ];
            foreach ($books as $b): ?>
                <div class="col-md-3">
                    <div class="card-dashboard">
                        <div class="icon-bg">📗</div>
                        <h5><?= $b[0] == 'cover1.jpg' ? $b[1] : htmlspecialchars($b[1]); ?></h5>
                        <p><em><?= $b[2]; ?></em></p>
                        <button class="btn btn-outline-success btn-sm">Baca Detail</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- AGENDA -->
    <div class="mt-5">
        <h3 class="text-center mb-4">📅 Agenda Kegiatan Perpustakaan</h3>
        <div class="row g-4 text-center">
            <div class="col-md-3"><div class="info-card"><h6>Bedah Buku</h6><p>10 November 2025</p></div></div>
            <div class="col-md-3"><div class="info-card"><h6>Pelatihan Literasi Digital</h6><p>15 November 2025</p></div></div>
            <div class="col-md-3"><div class="info-card"><h6>Lomba Puisi Nasional</h6><p>20 November 2025</p></div></div>
            <div class="col-md-3"><div class="info-card"><h6>Donasi Buku & Amal</h6><p>30 November 2025</p></div></div>
        </div>
    </div>

    <!-- TESTIMONI -->
    <div class="mt-5">
        <h3 class="text-center mb-4">💬 Testimoni Pembaca</h3>
        <div class="row g-4">
            <div class="col-md-4"><div class="info-card"><p>"Ruang bacanya nyaman dan koleksinya lengkap banget!"</p><strong>- Sinta R.</strong></div></div>
            <div class="col-md-4"><div class="info-card"><p>"Petugasnya ramah dan membantu saya mencari referensi skripsi."</p><strong>- Dimas A.</strong></div></div>
            <div class="col-md-4"><div class="info-card"><p>"Aku suka fitur rekomendasi buku, jadi nggak bingung mau baca apa."</p><strong>- Laila M.</strong></div></div>
        </div>
    </div>

    <!-- FUN FACT -->
    <div class="mt-5 text-center">
        <div class="info-card">
            <h4>📖 Tahukah Kamu?</h4>
            <p>Indonesia memiliki lebih dari <strong>160.000 perpustakaan</strong> — salah satu yang terbanyak di dunia!</p>
        </div>
    </div>

    <!-- QUOTE -->
    <div class="quote-carousel mt-5">
        <p id="quote">"Membaca adalah jendela dunia yang membuka pikiran."</p>
        <span>📗 - Perpustakaan Mini</span>
    </div>
</div>
<script>
const quotes = [
    '"Buku adalah sahabat terbaik manusia yang tak pernah mengkhianati."',
    '"Perpustakaan adalah laboratorium ide dan imajinasi."',
    '"Setiap halaman buku adalah langkah menuju kebijaksanaan."',
    '"Membaca adalah seni memahami dunia tanpa keluar rumah."'
];
let i = 0;
setInterval(() => {
    document.getElementById('quote').innerText = quotes[i % quotes.length];
    i++;
}, 5000);
</script>

<?php include 'footer.php'; ?>
