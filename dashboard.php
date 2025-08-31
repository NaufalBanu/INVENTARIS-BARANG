<?php
// File: dashboard.php
$page_title = 'Dashboard - Sistem Inventaris';
require_once __DIR__ . '/config/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

// Fungsi untuk mendapatkan statistik barang
function getStatistikBarang() {
    global $pdo;
    
    $statistik = [
        'total' => 0,
        'baik' => 0,
        'rusak' => 0,
        'hilang' => 0
    ];
    
    // Total barang
    $sql = "SELECT COUNT(*) as total FROM barang";
    $stmt = $pdo->query($sql);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $statistik['total'] = $result['total'];
    
    // Barang dengan kondisi baik
    $sql = "SELECT COUNT(*) as total FROM barang WHERE kondisi = 'baik'";
    $stmt = $pdo->query($sql);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $statistik['baik'] = $result['total'];
    
    // Barang dengan kondisi rusak
    $sql = "SELECT COUNT(*) as total FROM barang WHERE kondisi = 'rusak'";
    $stmt = $pdo->query($sql);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $statistik['rusak'] = $result['total'];
    
    // Barang dengan kondisi hilang
    $sql = "SELECT COUNT(*) as total FROM barang WHERE kondisi = 'hilang'";
    $stmt = $pdo->query($sql);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $statistik['hilang'] = $result['total'];
    
    return $statistik;
}

$statistik = getStatistikBarang();
?>

<main class="main-content">
    <div class="content-header">
       
    </div>
    
    <div class="dashboard-stats">
        <div class="stat-card">
            <h3>Total Barang</h3>
            <div class="stat-number"><?php echo $statistik['total']; ?></div>
            <p>Seluruh barang dalam inventaris</p>
        </div>
        
        <div class="stat-card">
            <h3>Barang Baik</h3>
            <div class="stat-number"><?php echo $statistik['baik']; ?></div>
            <p>Dalam kondisi baik</p>
        </div>
        
        <div class="stat-card">
            <h3>Barang Rusak</h3>
            <div class="stat-number"><?php echo $statistik['rusak']; ?></div>
            <p>Perlu perbaikan</p>
        </div>
        
        <div class="stat-card">
            <h3>Barang Hilang</h3>
            <div class="stat-number"><?php echo $statistik['hilang']; ?></div>
            <p>Dilaporkan hilang</p>
        </div>
    </div>
    
    <div class="dashboard-charts">
        <div class="chart-container">
            <h3>Distribusi Kondisi Barang</h3>
            <div style="height: 300px;">
                <canvas id="conditionChart"></canvas>
            </div>
        </div>
        
        <div class="recent-activity">
            <h3>Aktivitas Terbaru</h3>
            <div class="activity-list">
                <?php
                $sql = "SELECT la.*, u.nama_lengkap 
                        FROM log_aktivitas la 
                        LEFT JOIN users u ON la.user_id = u.id 
                        ORDER BY la.created_at DESC 
                        LIMIT 5";
                $stmt = $pdo->query($sql);
                $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (count($activities) > 0) {
                    foreach ($activities as $activity) {
                        echo '<div class="activity-item">';
                        echo '<p><strong>' . $activity['nama_lengkap'] . '</strong> ' . $activity['aktivitas'] . '</p>';
                        echo '<small>' . date('d M Y H:i', strtotime($activity['created_at'])) . '</small>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>Tidak ada aktivitas terbaru.</p>';
                }
                ?>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data untuk chart
const conditionData = {
    labels: ['Baik', 'Rusak', 'Hilang'],
    datasets: [{
        data: [<?php echo $statistik['baik']; ?>, <?php echo $statistik['rusak']; ?>, <?php echo $statistik['hilang']; ?>],
        backgroundColor: ['#4caf50', '#ff9800', '#f44336']
    }]
};

// Render chart
window.onload = function() {
    const ctx = document.getElementById('conditionChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: conditionData,
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
};
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>