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
global $pdo;

// Ambil data user
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    // Reset password ke default
    $password = password_hash('user123', PASSWORD_DEFAULT);
    
    $sql = "UPDATE users SET password = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$password, $id])) {
        addLog('Reset password pengguna: ' . $user['username'], 'users', $id);
        $_SESSION['success'] = 'Password berhasil direset! Password baru: user123';
    } else {
        $_SESSION['error'] = 'Gagal mereset password!';
    }
} else {
    $_SESSION['error'] = 'Data pengguna tidak ditemukan!';
}

redirect('index.php');
?>