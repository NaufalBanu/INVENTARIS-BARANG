<?php
$page_title = 'Log Aktivitas - Sistem Inventaris';
require_once '../../config/functions.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

global $pdo;

// Pagination
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Hitung total data
$sql = "SELECT COUNT(*) as total FROM log_aktivitas";
$stmt = $pdo->query($sql);
$total_data = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data log
$sql = "SELECT la.*, u.nama_lengkap 
        FROM log_aktivitas la 
        LEFT JOIN users u ON la.user_id = u.id 
        ORDER BY la.created_at DESC 
        LIMIT $limit OFFSET $offset";
$stmt = $pdo->query($sql);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
/* Styles for Log Aktivitas Page */
.content-body {
    padding: 20px;
    background: #f8f9fa;
    min-height: calc(100vh - 150px);
}

.logs-header {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-bottom: 25px;
    text-align: center;
}

.logs-header h2 {
    color: #2c3e50;
    margin: 0 0 10px 0;
    font-size: 28px;
}

.logs-header p {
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

.log-type {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.log-login { background: #e8f5e8; color: #27ae60; }
.log-insert { background: #e3f2fd; color: #1976d2; }
.log-update { background: #fff3e0; color: #f57c00; }
.log-delete { background: #ffebee; color: #d32f2f; }
.log-system { background: #f3e5f5; color: #7b1fa2; }

.log-user {
    font-weight: 600;
    color: #2c3e50;
}

.log-time {
    color: #7f8c8d;
    font-size: 12px;
    display: block;
    margin-top: 4px;
}

.log-activity {
    line-height: 1.5;
    max-width: 300px;
}

.log-table {
    font-weight: 600;
    color: #7f8c8d;
}

.log-id {
    background: #f8f9fa;
    padding: 4px 8px;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    font-size: 12px;
    color: #2c3e50;
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 25px;
    flex-wrap: wrap;
}

.page-link {
    padding: 10px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    color: #2c3e50;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    min-width: 45px;
    text-align: center;
}

.page-link:hover {
    border-color: #3498db;
    background: #3498db;
    color: white;
    transform: translateY(-2px);
}

.page-link.active {
    background: #2c3e50;
    border-color: #2c3e50;
    color: white;
}

.page-link.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.page-link.disabled:hover {
    border-color: #e0e0e0;
    background: transparent;
    color: #2c3e50;
    transform: none;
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
    
    .pagination {
        gap: 4px;
    }
    
    .page-link {
        padding: 8px 12px;
        min-width: 40px;
        font-size: 14px;
    }
    
    .log-activity {
        max-width: 200px;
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
    
    .pagination {
        flex-direction: column;
        align-items: center;
    }
    
    .page-link {
        width: 100%;
        max-width: 200px;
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

/* Scrollbar styling */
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

/* Hover effects */
.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
}

.log-type {
    transition: all 0.3s ease;
}

.log-type:hover {
    transform: scale(1.05);
}
</style>

<main class="main-content">
    <div class="logs-header">
        <h2>📋 Log Aktivitas Sistem</h2>
        <p>Riwayat lengkap semua aktivitas pengguna dalam sistem inventaris</p>
    </div>
    
    <div class="content-body">
        <div class="stats-overview">
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($total_data); ?></div>
                <div class="stat-label">Total Aktivitas</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($limit); ?></div>
                <div class="stat-label">Item per Halaman</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($total_pages); ?></div>
                <div class="stat-label">Total Halaman</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($page); ?></div>
                <div class="stat-label">Halaman Aktif</div>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>🕒 Waktu</th>
                        <th>👤 Pengguna</th>
                        <th>📝 Aktivitas</th>
                        <th>🗂️ Tabel</th>
                        <th>🔗 ID Terkait</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($logs) > 0): ?>
                        <?php $no = 1 + $offset; ?>
                        <?php foreach ($logs as $log): ?>
                            <?php
                            // Determine log type for styling
                            $logType = 'log-system';
                            $logIcon = '⚙️';
                            
                            if (stripos($log['aktivitas'], 'login') !== false) {
                                $logType = 'log-login';
                                $logIcon = '🔐';
                            } elseif (stripos($log['aktivitas'], 'tambah') !== false || stripos($log['aktivitas'], 'insert') !== false) {
                                $logType = 'log-insert';
                                $logIcon = '➕';
                            } elseif (stripos($log['aktivitas'], 'ubah') !== false || stripos($log['aktivitas'], 'update') !== false) {
                                $logType = 'log-update';
                                $logIcon = '✏️';
                            } elseif (stripos($log['aktivitas'], 'hapus') !== false || stripos($log['aktivitas'], 'delete') !== false) {
                                $logType = 'log-delete';
                                $logIcon = '🗑️';
                            }
                            ?>
                            <tr>
                                <td><strong><?php echo $no++; ?></strong></td>
                                <td>
                                    <span class="log-time"><?php echo date('d M Y', strtotime($log['created_at'])); ?></span>
                                    <span class="log-time"><?php echo date('H:i:s', strtotime($log['created_at'])); ?></span>
                                </td>
                                <td>
                                    <span class="log-user"><?php echo htmlspecialchars($log['nama_lengkap']); ?></span>
                                </td>
                                <td>
                                    <span class="log-type <?php echo $logType; ?>">
                                        <?php echo $logIcon; ?> <?php echo htmlspecialchars($log['aktivitas']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="log-table"><?php echo $log['tabel_terkait'] ?: '-'; ?></span>
                                </td>
                                <td>
                                    <?php if ($log['id_terkait']): ?>
                                        <span class="log-id">#<?php echo $log['id_terkait']; ?></span>
                                    <?php else: ?>
                                        <span class="log-table">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-state-icon">📝</div>
                                    <h3>Belum Ada Aktivitas</h3>
                                    <p>Log aktivitas akan muncul di sini ketika pengguna melakukan tindakan dalam sistem</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>" class="page-link">← Sebelumnya</a>
            <?php else: ?>
                <span class="page-link disabled">← Sebelumnya</span>
            <?php endif; ?>
            
            <?php 
            // Show limited page numbers
            $startPage = max(1, $page - 2);
            $endPage = min($total_pages, $startPage + 4);
            $startPage = max(1, $endPage - 4);
            
            for ($i = $startPage; $i <= $endPage; $i++): ?>
                <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="page-link">Selanjutnya →</a>
            <?php else: ?>
                <span class="page-link disabled">Selanjutnya →</span>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Highlight recent logs (last 5 minutes)
    const logs = document.querySelectorAll('.data-table tr');
    const now = new Date();
    
    logs.forEach(log => {
        const timeText = log.querySelector('.log-time:nth-child(2)');
        if (timeText) {
            const timeParts = timeText.textContent.split(':');
            const logTime = new Date();
            logTime.setHours(parseInt(timeParts[0]));
            logTime.setMinutes(parseInt(timeParts[1]));
            logTime.setSeconds(parseInt(timeParts[2]));
            
            // Check if log is from last 5 minutes
            const timeDiff = (now - logTime) / 1000 / 60; // difference in minutes
            if (timeDiff <= 5) {
                log.style.backgroundColor = '#fffde7';
                log.style.borderLeft = '4px solid #ffc107';
            }
        }
    });
    
    // Add smooth scrolling for pagination
    document.querySelectorAll('.page-link').forEach(link => {
        link.addEventListener('click', function(e) {
            if (!this.classList.contains('disabled') && !this.classList.contains('active')) {
                e.preventDefault();
                document.body.style.opacity = '0.7';
                setTimeout(() => {
                    window.location.href = this.href;
                }, 300);
            }
        });
    });
});
</script>

<?php
require_once '../../includes/footer.php';
?>