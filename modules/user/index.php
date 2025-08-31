<?php
$page_title = 'Manajemen Pengguna - Sistem Inventaris';
require_once '../../config/functions.php';

if (!isAdmin()) {
    $_SESSION['error'] = 'Akses ditolak! Halaman ini hanya untuk administrator.';
    redirect('../../dashboard.php');
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

global $pdo;
$sql = "SELECT * FROM users ORDER BY created_at DESC";
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung statistik pengguna
$total_users = count($users);
$admin_count = 0;
$staf_count = 0;

foreach ($users as $user) {
    if ($user['role'] === 'admin') $admin_count++;
    if ($user['role'] === 'staf') $staf_count++;
}
?>

<style>
/* Styles for Manajemen Pengguna Page */
.content-body {
    padding: 20px;
    background: #f8f9fa;
    min-height: calc(100vh - 150px);
}

.users-header {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-bottom: 25px;
    text-align: center;
}

.users-header h2 {
    color: #2c3e50;
    margin: 0 0 10px 0;
    font-size: 28px;
}

.users-header p {
    color: #7f8c8d;
    margin: 0;
    font-size: 16px;
}

.stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    text-align: center;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.stat-number {
    font-size: 32px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 5px;
}

.stat-label {
    color: #7f8c8d;
    font-size: 14px;
    font-weight: 600;
}

.stat-card:nth-child(1) { border-top: 4px solid #3498db; }
.stat-card:nth-child(2) { border-top: 4px solid #27ae60; }
.stat-card:nth-child(3) { border-top: 4px solid #e74c3c; }

.table-responsive {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    overflow-x: auto;
    margin-bottom: 25px;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    background: linear-gradient(135deg, #2c3e50, #34495e);
    color: white;
    padding: 18px;
    text-align: left;
    font-weight: 600;
    font-size: 14px;
    position: sticky;
    top: 0;
}

.data-table td {
    padding: 16px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.data-table tr:hover {
    background: #f8f9fa;
    transform: translateY(-1px);
    transition: all 0.2s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.data-table tr:nth-child(even) {
    background: #fafafa;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-admin {
    background: #e3f2fd;
    color: #1976d2;
}

.status-staf {
    background: #e8f5e8;
    color: #27ae60;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 16px;
    margin-right: 10px;
}

.user-info {
    display: flex;
    align-items: center;
}

.user-details {
    display: flex;
    flex-direction: column;
}

.username {
    font-weight: 600;
    color: #2c3e50;
}

.user-email {
    color: #7f8c8d;
    font-size: 12px;
}

.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn-edit {
    background: #f39c12;
    color: white;
}

.btn-edit:hover {
    background: #d68910;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(243, 156, 18, 0.3);
}

.btn-warning {
    background: #3498db;
    color: white;
}

.btn-warning:hover {
    background: #2980b9;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(52, 152, 219, 0.3);
}

.btn-delete {
    background: #e74c3c;
    color: white;
}

.btn-delete:hover {
    background: #c0392b;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(231, 76, 60, 0.3);
}

.btn-disabled {
    background: #95a5a6;
    color: white;
    cursor: not-allowed;
    opacity: 0.6;
}

.btn-disabled:hover {
    background: #95a5a6;
    transform: none;
    box-shadow: none;
}

.text-center {
    text-align: center;
}

.content-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding: 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.content-header h2 {
    color: #2c3e50;
    margin: 0;
}

.action-buttons-header {
    display: flex;
    gap: 10px;
}

.btn-primary {
    background: linear-gradient(135deg, #27ae60, #229954);
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #229954, #1e7e34);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(39, 174, 96, 0.3);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #7f8c8d;
}

.empty-state-icon {
    font-size: 64px;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    color: #2c3e50;
    margin: 0 0 10px 0;
    font-size: 24px;
}

.empty-state p {
    margin: 0;
    font-size: 16px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .stats-overview {
        grid-template-columns: 1fr;
    }
    
    .data-table {
        font-size: 12px;
    }
    
    .data-table th,
    .data-table td {
        padding: 12px 8px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        text-align: center;
    }
    
    .content-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .user-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .user-avatar {
        margin-right: 0;
        margin-bottom: 5px;
    }
}

@media (max-width: 480px) {
    .data-table {
        display: block;
        overflow-x: auto;
    }
    
    .data-table th,
    .data-table td {
        white-space: nowrap;
    }
}

/* Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.table-responsive {
    animation: fadeIn 0.6s ease;
}

/* Badge animations */
.status-badge {
    transition: all 0.3s ease;
}

.status-badge:hover {
    transform: scale(1.05);
}

/* Custom scrollbar */
.table-responsive::-webkit-scrollbar {
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Role icons */
.role-icon {
    margin-right: 5px;
    font-size: 14px;
}

/* Timestamp styling */
.timestamp {
    color: #7f8c8d;
    font-size: 12px;
    display: block;
    margin-top: 4px;
}
</style>

<main class="main-content">
    <div class="users-header">
        <h2>👥 Manajemen Pengguna Sistem</h2>
        <p>Kelola semua pengguna yang memiliki akses ke sistem inventaris</p>
    </div>
    
    <div class="content-body">
        <div class="stats-overview">
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($total_users); ?></div>
                <div class="stat-label">Total Pengguna</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($admin_count); ?></div>
                <div class="stat-label">Administrator</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($staf_count); ?></div>
                <div class="stat-label">Staff</div>
            </div>
        </div>
        
        <div class="content-header">
            <h2>Daftar Pengguna</h2>
            <div class="action-buttons-header">
                <a href="tambah.php" class="btn-primary">
                    <span>➕</span> Tambah Pengguna Baru
                </a>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pengguna</th>
                        <th>Nama Lengkap</th>
                        <th>Role</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($users) > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><strong><?php echo $no++; ?></strong></td>
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            <?php echo strtoupper(substr($user['username'], 0, 2)); ?>
                                        </div>
                                        <div class="user-details">
                                            <span class="username"><?php echo htmlspecialchars($user['username']); ?></span>
                                            <span class="user-email">ID: <?php echo $user['id']; ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($user['nama_lengkap']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $user['role']; ?>">
                                        <?php 
                                        $roleIcon = '👤';
                                        if ($user['role'] === 'admin') $roleIcon = '👑';
                                        if ($user['role'] === 'staf') $roleIcon = '👨‍💼';
                                        echo $roleIcon . ' ' . ucfirst($user['role']); 
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <span><?php echo date('d M Y', strtotime($user['created_at'])); ?></span>
                                    <span class="timestamp"><?php echo date('H:i', strtotime($user['created_at'])); ?></span>
                                </td>
                                <td class="action-buttons">
                                    <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                                    <a href="reset_password.php?id=<?php echo $user['id']; ?>" class="btn btn-warning" onclick="return confirm('Reset password pengguna ini? Password akan direset ke default.')">🔑 Reset</a>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <a href="hapus.php?id=<?php echo $user['id']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">🗑️ Hapus</a>
                                    <?php else: ?>
                                        <span class="btn btn-disabled">🚫 Diri Sendiri</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-state-icon">👥</div>
                                    <h3>Belum Ada Pengguna</h3>
                                    <p>Mulai dengan menambahkan pengguna pertama ke sistem</p>
                                    <a href="tambah.php" class="btn-primary" style="margin-top: 20px;">Tambah Pengguna Pertama</a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Konfirmasi untuk aksi berbahaya
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('⚠️ Apakah Anda yakin ingin menghapus pengguna ini?\n\nTindakan ini tidak dapat dibatalkan!')) {
                e.preventDefault();
            }
        });
    });
    
    const resetButtons = document.querySelectorAll('.btn-warning');
    resetButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('🔑 Reset password pengguna ini?\n\nPassword akan direset ke nilai default.')) {
                e.preventDefault();
            }
        });
    });
    
    // Highlight admin users
    const adminRows = document.querySelectorAll('.status-admin').forEach(badge => {
        const row = badge.closest('tr');
        if (row) {
            row.style.borderLeft = '4px solid #3498db';
        }
    });
    
    // Hover effects
    const tableRows = document.querySelectorAll('.data-table tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.1)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });
});
</script>

<?php
require_once '../../includes/footer.php';
?>