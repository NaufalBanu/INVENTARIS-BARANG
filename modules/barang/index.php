<?php
$page_title = 'Manajemen Barang - Sistem Inventaris';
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
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $filters['search'] = $_GET['search'];
}

$barang = getBarang($filters);
?>

<style>
/* Styles for Management Barang Page */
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

.action-buttons {
    display: flex;
    gap: 5px;
}

.btn-edit {
    background: #f39c12;
    color: white;
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 3px;
    font-size: 12px;
}

.btn-delete {
    background: #e74c3c;
    color: white;
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 3px;
    font-size: 12px;
}

.btn-edit:hover {
    background: #d68910;
}

.btn-delete:hover {
    background: #c0392b;
}

.text-center {
    text-align: center;
}

.content-header {
    display: flex;
    justify-content: between;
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

.action-buttons-header {
    display: flex;
    gap: 10px;
}

.btn-primary {
    background: #27ae60;
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 4px;
    font-weight: 600;
}

.btn-primary:hover {
    background: #229954;
}

/* Responsive Design */
@media (max-width: 768px) {
    .filter-row {
        flex-direction: column;
    }
    
    .filter-group {
        width: 100%;
    }
    
    .data-table {
        font-size: 14px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .content-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
}
</style>

<main class="main-content">
    <div class="content-header">
        <h2>Manajemen Data Barang</h2>
        <div class="action-buttons-header">
            <a href="tambah.php" class="btn-primary">+   Tambah Barang</a>
        </div>
    </div>
    
    <div class="content-body">
        <div class="filter-section">
            <form method="GET" action="">
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="kondisi">Kondisi Barang:</label>
                        <select id="kondisi" name="kondisi">
                            <option value="">Semua Kondisi</option>
                            <option value="baik" <?php echo (isset($_GET['kondisi']) && $_GET['kondisi'] == 'baik') ? 'selected' : ''; ?>>Baik</option>
                            <option value="rusak" <?php echo (isset($_GET['kondisi']) && $_GET['kondisi'] == 'rusak') ? 'selected' : ''; ?>>Rusak</option>
                            <option value="hilang" <?php echo (isset($_GET['kondisi']) && $_GET['kondisi'] == 'hilang') ? 'selected' : ''; ?>>Hilang</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="lokasi">Lokasi Penyimpanan:</label>
                        <input type="text" id="lokasi" name="lokasi" value="<?php echo isset($_GET['lokasi']) ? $_GET['lokasi'] : ''; ?>" placeholder="Masukkan lokasi...">
                    </div>
                    
                    <div class="filter-group">
                        <label for="search">Pencarian:</label>
                        <input type="text" id="search" name="search" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" placeholder="Cari nama atau kode barang...">
                    </div>
                    
                    <div class="filter-group">
                        <button type="submit" class="btn-filter">🔍 Terapkan Filter</button>
                        <a href="index.php" class="btn-reset">🔄 Reset</a>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Tanggal Masuk</th>
                        <th>Ditambahkan Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($barang) > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($barang as $item): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo $item['kode_barang']; ?></strong></td>
                                <td><?php echo $item['nama_barang']; ?></td>
                                <td><?php echo number_format($item['jumlah']); ?> unit</td>
                                <td><?php echo $item['lokasi']; ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $item['kondisi']; ?>">
                                        <?php echo ucfirst($item['kondisi']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($item['tanggal_masuk'])); ?></td>
                                <td><?php echo $item['created_by_name']; ?></td>
                                <td class="action-buttons">
                                    <a href="edit.php?id=<?php echo $item['id']; ?>" class="btn-edit">✏️ Edit</a>
                                    <a href="hapus.php?id=<?php echo $item['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus barang ini?')">🗑️ Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center">
                                <div style="padding: 40px; text-align: center; color: #6c757d;">
                                    <div style="font-size: 48px; margin-bottom: 10px;">📦</div>
                                    <h3 style="margin: 10px 0; color: #2c3e50;">Tidak ada data barang</h3>
                                    <p>Silakan tambah barang baru atau sesuaikan filter pencarian Anda.</p>
                                    <a href="tambah.php" class="btn-primary" style="margin-top: 15px;">Tambah Barang Pertama</a>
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
// JavaScript untuk meningkatkan UX
document.addEventListener('DOMContentLoaded', function() {
    // Konfirmasi sebelum menghapus
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus barang ini?')) {
                e.preventDefault();
            }
        });
    });
    
    // Auto-submit filter ketika select berubah
    const filterSelect = document.getElementById('kondisi');
    if (filterSelect) {
        filterSelect.addEventListener('change', function() {
            this.form.submit();
        });
    }
    
    // Highlight row on hover
    const tableRows = document.querySelectorAll('.data-table tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#e8f4fc';
        });
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
});
</script>

<?php
require_once '../../includes/footer.php';
?>