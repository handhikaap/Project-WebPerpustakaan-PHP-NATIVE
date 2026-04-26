<?php
// transactions.php
$page_title = "Transaksi Peminjaman";
include '../frontend/header.php';

$transaction = new Transaction();
$member_crud = new Crud('members');
$book_crud = new Crud('books');
$borrow_crud = new Crud('borrow_transactions');
$message = '';

// --- LOGIKA UNTUK TRANSAKSI PEMINJAMAN ---
if (isset($_POST['borrow_book'])) {
    $member_id = $_POST['member_id'];
    $book_id = $_POST['book_id'];

    $result = $transaction->borrowBook($member_id, $book_id);

    if ($result === true) {
        $message = "<div class='alert alert-success'>Buku berhasil dipinjam! Stok telah dikurangi.</div>";
    } else {
        $message = "<div class='alert alert-danger'>$result</div>";
    }
}

// --- LOGIKA BARU UNTUK HAPUS TRANSAKSI ---
if (isset($_GET['delete_transaction'])) {
    $id = $_GET['delete_transaction'];
    $result = $transaction->deleteTransaction($id);

    if ($result === true) {
        $message = "<div class='alert alert-success'>Riwayat transaksi berhasil dihapus! Stok buku (jika relevan) telah dikembalikan.</div>";
    } else {
        $message = "<div class='alert alert-danger'>$result</div>";
    }
}

// --- Ambil data untuk dropdown ---
$members = $member_crud->read();
$books = $book_crud->read(); // Ambil buku yang stoknya > 0
$borrowed_list = $borrow_crud->read(); // Ambil data riwayat
?>
