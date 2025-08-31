<?php
$page_title = 'Laporan Inventaris - Sistem Inventaris';
require_once '../../config/functions.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// Filter
$filters = [];
if (isset($_GET['kondisi']) && !empty($_GET['kondisi'])) {
    $filters['kondisi'] = $_GET['kondisi'];
}
if (isset($_GET['lokasi']) && !empty($_GET['lokasi'])) {
    $filters['lokasi'] = $_GET['lokasi'];
}

$barang = getBarang($filters);

// Fungsi untuk mendapatkan statistik barang (ditambahkan langsung di file ini)
function getStatistikBarangLaporan() {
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

$statistik = getStatistikBarangLaporan();
?>

<style>
/* Styles for Laporan Page */
.content-body {
    padding: 20px;
    background: #f8f9fa;
    min-height: calc(100vh - 150px);
}

.filter-section {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: end;
}

.filter-group {
    flex: 1;
    min-width: 200px;
}

.filter-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #2c3e50;
}

.filter-group input,
.filter-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.btn-filter {
    background: #3498db;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
}

.btn-reset {
    background: #95a5a6;
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 4px;
    display: inline-block;
    font-weight: 600;
}

.btn-filter:hover {
    background: #2980b9;
}

.btn-reset:hover {
    background: #7f8c8d;
}

.report-summary {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.report-summary h3 {
    color: #2c3e50;
    margin-bottom: 15px;
}

.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.summary-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
}

.summary-card h4 {
    margin: 0 0 10px 0;
    font-size: 14px;
    font-weight: 600;
    opacity: 0.9;
}

.summary-card p {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
}

.summary-card:nth-child(2) {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.summary-card:nth-child(3) {
    background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
}

.summary-card:nth-child(4) {
    background: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
}

.table-responsive {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    background: #2c3e50;
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 600;
}

.data-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
}

.data-table tr:hover {
    background: #f8f9fa;
}

.data-table tr:nth-child(even) {
    background: #f5f5f5;
}

.status-badge {
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-baik {
    background: #d4edda;
    color: #155724;
}

.status-rusak {
    background: #fff3cd;
    color: #856404;
}

.status-hilang {
    background: #f8d7da;
    color: #721c24;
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
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.content-header h2 {
    color: #2c3e50;
    margin: 0;
}

.action-buttons {
    display: flex;
    gap: 10px;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-primary {
    background: #007bff;
    color: white;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.btn-success:hover { background: #218838; }
.btn-danger:hover { background: #c82333; }
.btn-primary:hover { background: #0069d9; }

/* Responsive Design */
@media (max-width: 768px) {
    .filter-row {
        flex-direction: column;
    }
    
    .filter-group {
        width: 100%;
    }
    
    .summary-cards {
        grid-template-columns: 1fr;
    }
    
    .data-table {
        font-size: 14px;
    }
    
    .content-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .action-buttons {
        flex-wrap: wrap;
        justify-content: center;
    }
}

.empty-state {
    text-align: center;
    padding: 40px;
    color: #6c757d;
}

.empty-state-icon {
    font-size: 48px;
    margin-bottom: 15px;
}
</style>

<main class="main-content">
    <div class="content-header">
        <h2>📊 Laporan Inventaris Barang</h2>
        <div class="action-buttons">
            <a href="export_excel.php?<?php echo http_build_query($_GET); ?>" class="btn btn-success">📊 Export Excel</a>
            <a href="export_pdf.php?<?php echo http_build_query($_GET); ?>" class="btn btn-danger">📄 Export PDF</a>
            <a href="cetak.php?<?php echo http_build_query($_GET); ?>" target="_blank" class="btn btn-primary">🖨️ Cetak</a>
        </div>
    </div>
    
    <div class="content-body">
        <div class="filter-section">
            <form method="GET" action="">
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="kondisi">🔍 Kondisi Barang:</label>
                        <select id="kondisi" name="kondisi">
                            <option value="">Semua Kondisi</option>
                            <option value="baik" <?php echo (isset($_GET['kondisi']) && $_GET['kondisi'] == 'baik') ? 'selected' : ''; ?>>✅ Baik</option>
                            <option value="rusak" <?php echo (isset($_GET['kondisi']) && $_GET['kondisi'] == 'rusak') ? 'selected' : ''; ?>>⚠️ Rusak</option>
                            <option value="hilang" <?php echo (isset($_GET['kondisi']) && $_GET['kondisi'] == 'hilang') ? 'selected' : ''; ?>>❌ Hilang</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="lokasi">📍 Lokasi Penyimpanan:</label>
                        <input type="text" id="lokasi" name="lokasi" value="<?php echo isset($_GET['lokasi']) ? $_GET['lokasi'] : ''; ?>" placeholder="Masukkan lokasi...">
                    </div>
                    
                    <div class="filter-group">
                        <button type="submit" class="btn btn-filter">🔍 Terapkan Filter</button>
                        <a href="index.php" class="btn btn-reset">🔄 Reset Filter</a>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="report-summary">
            <h3>📈 Ringkasan Statistik</h3>
            <div class="summary-cards">
                <div class="summary-card">
                    <h4>Total Barang</h4>
                    <p><?php echo number_format($statistik['total']); ?> Item</p>
                </div>
                <div class="summary-card">
                    <h4>Kondisi Baik</h4>
                    <p><?php echo number_format($statistik['baik']); ?> Item</p>
                </div>
                <div class="summary-card">
                    <h4>Kondisi Rusak</h4>
                    <p><?php echo number_format($statistik['rusak']); ?> Item</p>
                </div>
                <div class="summary-card">
                    <h4>Kondisi Hilang</h4>
                    <p><?php echo number_format($statistik['hilang']); ?> Item</p>
                </div>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Tanggal Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($barang) > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($barang as $item): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo htmlspecialchars($item['kode_barang']); ?></strong></td>
                                <td><?php echo htmlspecialchars($item['nama_barang']); ?></td>
                                <td><?php echo number_format($item['jumlah']); ?></td>
                                <td><?php echo htmlspecialchars($item['lokasi']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $item['kondisi']; ?>">
                                        <?php 
                                        $icon = '';
                                        if ($item['kondisi'] == 'baik') $icon = '✅ ';
                                        if ($item['kondisi'] == 'rusak') $icon = '⚠️ ';
                                        if ($item['kondisi'] == 'hilang') $icon = '❌ ';
                                        echo $icon . ucfirst($item['kondisi']); 
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($item['tanggal_masuk'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-state">
                                <div class="empty-state-icon">📦</div>
                                <h3>Tidak ada data barang</h3>
                                <p>Silakan sesuaikan filter pencarian atau tambah data barang baru.</p>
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
    // Auto-submit filter ketika select berubah
    const filterSelect = document.getElementById('kondisi');
    if (filterSelect) {
        filterSelect.addEventListener('change', function() {
            this.form.submit();
        });
    }
    
    // Highlight filter yang aktif
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.toString()) {
        document.querySelectorAll('.filter-group input, .filter-group select').forEach(input => {
            if (urlParams.has(input.name) && urlParams.get(input.name)) {
                input.style.borderColor = '#28a745';
                input.style.boxShadow = '0 0 0 2px rgba(40, 167, 69, 0.2)';
            }
        });
    }
});
</script>

<?php
require_once '../../includes/footer.php';
?>