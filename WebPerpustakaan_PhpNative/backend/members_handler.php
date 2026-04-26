<?php
// members.php
$page_title = "Manajemen Anggota";
include '../frontend/header.php'; // Panggil header (pastikan path-nya benar jika Anda memindah file)

$member_crud = new Crud('members'); // Gunakan tabel 'members'
$message = '';

// --- LOGIKA UNTUK CREATE & UPDATE ---
if (isset($_POST['save_member'])) {
    $id = $_POST['member_id'];
    $data = [
        'member_name' => $_POST['member_name'],
        'email' => $_POST['email'],
        'join_date' => $_POST['join_date']
    ];

    if (empty($id)) {
        // Create
        if ($member_crud->create($data)) {
            $message = "<div class='alert alert-success'>Anggota berhasil ditambahkan!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Gagal menambahkan anggota.</div>";
        }
    } else {
        // Update
        if ($member_crud->update($id, $data)) {
            $message = "<div class='alert alert-success'>Anggota berhasil diperbarui!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Gagal memperbarui anggota.</div>";
        }
    }
}

// --- LOGIKA UNTUK DELETE ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($member_crud->delete($id)) {
        $message = "<div class='alert alert-success'>Anggota berhasil dihapus!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Gagal menghapus anggota.</div>";
    }
}

// --- READ (Ambil semua anggota untuk ditampilkan) ---
$members = $member_crud->read();