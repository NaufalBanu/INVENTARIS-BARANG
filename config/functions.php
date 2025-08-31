<?php
// File: config/functions.php
session_start();

// Fungsi untuk redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fungsi untuk mengecek apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fungsi untuk mengecek role user
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Include database connection
require_once __DIR__ . '/database.php';

// Fungsi untuk verifikasi password sederhana
function simpleVerifyPassword($input_password, $stored_password) {
    // Jika password disimpan sebagai plain text, bandingkan langsung
    if ($input_password === $stored_password) {
        return true;
    }
    
    // Jika password di-hash, gunakan password_verify
    if (password_verify($input_password, $stored_password)) {
        return true;
    }
    
    return false;
}

// Fungsi untuk menambahkan log aktivitas
function addLog($aktivitas, $tabel_terkait = null, $id_terkait = null) {
    global $pdo;
    
    if (isset($_SESSION['user_id'])) {
        $sql = "INSERT INTO log_aktivitas (user_id, aktivitas, tabel_terkait, id_terkait) 
                VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_SESSION['user_id'], $aktivitas, $tabel_terkait, $id_terkait]);
    }
}

// Fungsi untuk mendapatkan data barang dengan filter
function getBarang($filters = []) {
    global $pdo;
    
    $sql = "SELECT b.*, u.nama_lengkap as created_by_name 
            FROM barang b 
            LEFT JOIN users u ON b.created_by = u.id 
            WHERE 1=1";
    $params = [];
    
    if (!empty($filters['kondisi'])) {
        $sql .= " AND b.kondisi = ?";
        $params[] = $filters['kondisi'];
    }
    
    if (!empty($filters['lokasi'])) {
        $sql .= " AND b.lokasi LIKE ?";
        $params[] = '%' . $filters['lokasi'] . '%';
    }
    
    if (!empty($filters['search'])) {
        $sql .= " AND (b.nama_barang LIKE ? OR b.kode_barang LIKE ?)";
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
    }
    
    $sql .= " ORDER BY b.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk menampilkan pesan flash
function flashMessage() {
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
        unset($_SESSION['success']);
    }
    
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-error">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
}
?>