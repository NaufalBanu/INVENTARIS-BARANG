<?php
$page_title = 'Edit Pengguna - Sistem Inventaris';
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

if (!$user) {
    $_SESSION['error'] = 'Data pengguna tidak ditemukan!';
    redirect('index.php');
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $role = $_POST['role'];
    
    global $pdo;
    
    // Validasi username unik (kecuali untuk user ini)
    $sql = "SELECT id FROM users WHERE username = ? AND id != ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $id]);
    
    if ($stmt->rowCount() > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $sql = "UPDATE users SET username = ?, nama_lengkap = ?, role = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$username, $nama_lengkap, $role, $id])) {
            addLog('Mengubah pengguna: ' . $username, 'users', $id);
            
            $_SESSION['success'] = 'Pengguna berhasil diupdate!';
            redirect('index.php');
        } else {
            $error = "Gagal mengupdate pengguna!";
        }
    }
}
?>

<main class="main-content">
    <div class="content-header">
        <h2>Edit Data Pengguna</h2>
        <a href="index.php" class="btn btn-back">Kembali</a>
    </div>
    
    <div class="content-body">
        <div class="form-container">
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" value="<?php echo $user['username']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap *</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo $user['nama_lengkap']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="role">Role *</label>
                    <select id="role" name="role" required>
                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option value="staf" <?php echo $user['role'] == 'staf' ? 'selected' : ''; ?>>Staf</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="index.php" class="btn btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php
require_once '../../includes/footer.php';
?>