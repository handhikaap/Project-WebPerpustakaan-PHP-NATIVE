<?php
// books.php
$page_title = "Manajemen Buku";
include '../frontend/header.php';

$book_crud = new Crud('books');
$message = '';

// --- LOGIKA UNTUK CREATE & UPDATE ---
if (isset($_POST['save_book'])) {
    $id = $_POST['book_id'];
    $data = [
        'title' => $_POST['title'],
        'author' => $_POST['author'],
        'stock' => $_POST['stock']
    ];

    if (empty($id)) {
        // Create
        if ($book_crud->create($data)) {
            $message = "<div class'alert alert-success'>Buku berhasil ditambahkan!</div>";
        } else {
            $message = "<div class'alert alert-danger'>Gagal menambahkan buku.</div>";
        }
    } else {
        // Update
        if ($book_crud->update($id, $data)) {
            $message = "<div class'alert alert-success'>Buku berhasil diperbarui!</div>";
        } else {
            $message = "<div class'alert alert-danger'>Gagal memperbarui buku.</div>";
        }
    }
}

// --- LOGIKA UNTUK DELETE ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($book_crud->delete($id)) {
        $message = "<div class'alert alert-success'>Buku berhasil dihapus!</div>";
    } else {
        $message = "<div class'alert alert-danger'>Gagal menghapus buku.</div>";
    }
}

// --- READ (Ambil semua buku untuk ditampilkan) ---
$books = $book_crud->read();
?>