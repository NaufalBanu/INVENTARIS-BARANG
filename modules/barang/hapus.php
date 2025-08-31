<?php
require_once '../../config/functions.php';

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = $_GET['id'];
global $pdo;

// Ambil data barang untuk log
$sql = "SELECT * FROM barang WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$barang = $stmt->fetch(PDO::FETCH_ASSOC);

if ($barang) {
    // Hapus barang
    $sql = "DELETE FROM barang WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$id])) {
        addLog('Menghapus barang: ' . $barang['nama_barang'], 'barang', $id);
        $_SESSION['success'] = 'Barang berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus barang!';
    }
} else {
    $_SESSION['error'] = 'Data barang tidak ditemukan!';
}

redirect('index.php');
?>