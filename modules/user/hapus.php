<?php
require_once '../../config/functions.php';

if (!isAdmin()) {
    $_SESSION['error'] = 'Akses ditolak! Halaman ini hanya untuk administrator.';
    redirect('../../dashboard.php');
}

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = $_GET['id'];

// Cegah penghapusan diri sendiri
if ($id == $_SESSION['user_id']) {
    $_SESSION['error'] = 'Tidak dapat menghapus akun sendiri!';
    redirect('index.php');
}

global $pdo;

// Ambil data user untuk log
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    // Hapus user
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$id])) {
        addLog('Menghapus pengguna: ' . $user['username'], 'users', $id);
        $_SESSION['success'] = 'Pengguna berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus pengguna!';
    }
} else {
    $_SESSION['error'] = 'Data pengguna tidak ditemukan!';
}

redirect('index.php');
?>