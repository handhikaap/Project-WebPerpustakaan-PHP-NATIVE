<?php
// backend/functions.php

require_once 'config.php';

// --- CLASS UNTUK AUTENTIKASI (LOGIN & REGISTRASI) ---
class Auth {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function register($username, $password) {
        // Validasi data (cek username unik)
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            return "Username sudah terdaftar.";
        }
        $stmt->close();

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashed_password);

        if ($stmt->execute()) {
            return true;
        } else {
            return "Registrasi gagal: " . $stmt->error;
        }
    }

    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                return true;
            }
        }
        return "Username atau password salah.";
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function logout() {
        session_destroy();
        // --- INI BAGIAN YANG DIUBAH ---
        // Arahkan kembali ke halaman Home (index.php) di root
        header("Location: ../frontend/index.php"); 
        exit;
    }
}

// --- CLASS UNTUK CRUD (CONTOH: BUKU) ---
class Crud {
    private $conn;
    private $table;

    public function __construct($table) {
        $db = new Database();
        $this->conn = $db->getConnection();
        $this->table = $table;
    }

    // Create
    public function create($data) {
        $columns = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), "?"));
        
        // Tentukan tipe data dinamis (sederhana)
        $types = "";
        foreach($data as $value) {
            if (is_int($value)) {
                $types .= "i";
            } elseif (is_double($value)) {
                $types .= "d";
            } else {
                $types .= "s";
            }
        }

        $stmt = $this->conn->prepare("INSERT INTO $this->table ($columns) VALUES ($placeholders)");
        $stmt->bind_param($types, ...array_values($data));
        
        return $stmt->execute();
    }

    // Read
    public function read($id = null) {
        $sql = "SELECT * FROM $this->table";
        if ($id) {
            $sql .= " WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        } else {
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }

    // Update
    public function update($id, $data) {
        $set_pairs = [];
        $types = "";
        $values = [];

        foreach ($data as $key => $value) {
            $set_pairs[] = "$key = ?";
            // Tentukan tipe data dinamis (sederhana)
            if (is_int($value)) {
                $types .= "i";
            } elseif (is_double($value)) {
                $types .= "d";
            } else {
                $types .= "s";
            }
            $values[] = $value;
        }
        $types .= "i"; // Untuk ID di WHERE
        $values[] = $id;

        $set_clause = implode(", ", $set_pairs);
        $stmt = $this->conn->prepare("UPDATE $this->table SET $set_clause WHERE id = ?");
        
        // Perlu bind_param, bukan execute($values) untuk tipe dinamis
        $stmt->bind_param($types, ...$values);
        return $stmt->execute();
    }

    // Delete
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM $this->table WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}

// --- CLASS UNTUK FITUR TRANSAKSI ---
class Transaction {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Fitur "Transaksi" yang melibatkan 2 tabel (books & borrow_transactions)
    public function borrowBook($member_id, $book_id) {
        // 1. Cek stok buku
        $book_crud = new Crud('books');
        $book = $book_crud->read($book_id);

        if ($book['stock'] <= 0) {
            return "Stok buku habis.";
        }

        // Mulai Transaksi Database (Penting agar data konsisten)
        $this->conn->begin_transaction();

        try {
            // 2. Kurangi stok buku
            $new_stock = $book['stock'] - 1;
            $this->conn->query("UPDATE books SET stock = $new_stock WHERE id = $book_id");

            // 3. Catat di tabel transaksi
            $borrow_date = date('Y-m-d');
            $stmt = $this->conn->prepare("INSERT INTO borrow_transactions (member_id, book_id, borrow_date) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $member_id, $book_id, $borrow_date);
            $stmt->execute();

            // Jika semua berhasil, commit
            $this->conn->commit();
            return true;

        } catch (mysqli_sql_exception $exception) {
            // Jika ada yg gagal, rollback
            $this->conn->rollback();
            return "Transaksi gagal: " . $exception->getMessage();
        }
    }

    // --- FUNGSI BARU UNTUK HAPUS RIWAYAT ADA DI SINI ---
    public function deleteTransaction($transaction_id) {
        // 1. Dapatkan detail transaksi (untuk tahu book_id dan status)
        $stmt = $this->conn->prepare("SELECT book_id, status FROM borrow_transactions WHERE id = ?");
        $stmt->bind_param("i", $transaction_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return "Transaksi tidak ditemukan.";
        }
        $transaction_data = $result->fetch_assoc();
        $book_id = $transaction_data['book_id'];
        $status = $transaction_data['status'];

        // Mulai Transaksi Database
        $this->conn->begin_transaction();

        try {
            // 2. Kembalikan stok HANYA JIKA statusnya masih 'borrowed'
            if ($status == 'borrowed') {
                $this->conn->query("UPDATE books SET stock = stock + 1 WHERE id = $book_id");
            }

            // 3. Hapus data transaksi
            $delete_stmt = $this->conn->prepare("DELETE FROM borrow_transactions WHERE id = ?");
            $delete_stmt->bind_param("i", $transaction_id);
            $delete_stmt->execute();

            // Jika semua berhasil, commit
            $this->conn->commit();
            return true;

        } catch (mysqli_sql_exception $exception) {
            // Jika ada yg gagal, rollback
            $this->conn->rollback();
            return "Gagal menghapus transaksi: " . $exception->getMessage();
        }
    }
}
?>