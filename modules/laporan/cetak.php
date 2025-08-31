<?php
$page_title = 'Cetak Laporan - Sistem Inventaris';
require_once '../../config/functions.php';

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
function getStatistikBarangCetak() {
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

$statistik = getStatistikBarangCetak();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Inventaris</title>
    <style>
        @page {
            size: landscape;
            margin: 15mm;
        }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0;
            padding: 20px;
            background: white;
            color: #333;
        }
        
        .header { 
            text-align: center; 
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #2c3e50;
        }
        
        .header h1 { 
            margin: 0 0 5px 0;
            color: #2c3e50;
            font-size: 24px;
        }
        
        .header p { 
            margin: 0;
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .summary { 
            margin-bottom: 25px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        
        .summary table { 
            width: 100%; 
            border-collapse: collapse;
            margin: 0;
        }
        
        .summary th, .summary td { 
            border: 1px solid #dee2e6; 
            padding: 12px; 
            text-align: center;
            font-size: 14px;
        }
        
        .summary th { 
            background-color: #2c3e50; 
            color: white;
            font-weight: 600;
        }
        
        .summary td {
            font-weight: bold;
            font-size: 16px;
        }
        
        .summary td:nth-child(1) { color: #2c3e50; }
        .summary td:nth-child(2) { color: #28a745; }
        .summary td:nth-child(3) { color: #ffc107; }
        .summary td:nth-child(4) { color: #dc3545; }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 25px;
            font-size: 12px;
        }
        
        th, td { 
            border: 1px solid #dee2e6; 
            padding: 10px; 
            text-align: left;
        }
        
        th { 
            background-color: #34495e; 
            color: white;
            font-weight: 600;
            text-align: center;
        }
        
        tr:nth-child(even) { 
            background-color: #f8f9fa; 
        }
        
        tr:hover { 
            background-color: #e9ecef; 
        }
        
        .footer { 
            margin-top: 30px; 
            text-align: right; 
            font-size: 12px; 
            color: #6c757d;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
        }
        
        .text-center { 
            text-align: center; 
        }
        
        .text-right { 
            text-align: right; 
        }
        
        .condition-baik {
            background-color: #d4edda;
            color: #155724;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
        }
        
        .condition-rusak {
            background-color: #fff3cd;
            color: #856404;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
        }
        
        .condition-hilang {
            background-color: #f8d7da;
            color: #721c24;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
        }
        
        .filter-info {
            background: #e3f2fd;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 4px solid #2196f3;
            font-size: 14px;
        }
        
        @media print {
            .no-print { 
                display: none; 
            }
            
            body { 
                margin: 0;
                padding: 15mm;
            }
            
            .header {
                margin-bottom: 20px;
            }
            
            table {
                page-break-inside: avoid;
            }
            
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            
            .summary {
                background: none;
                border: 1px solid #000;
            }
        }
        
        @media screen {
            .no-print {
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: white;
                padding: 15px;
                border-radius: 8px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                z-index: 1000;
            }
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            margin: 0 5px;
            transition: all 0.3s;
        }
        
        .btn-print {
            background: #28a745;
            color: white;
        }
        
        .btn-print:hover {
            background: #218838;
        }
        
        .btn-close {
            background: #dc3545;
            color: white;
        }
        
        .btn-close:hover {
            background: #c82333;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 LAPORAN INVENTARIS BARANG</h1>
        <p>Sistem Manajemen Inventaris Barang - <?php echo date('d F Y'); ?></p>
    </div>
    
    <?php if (!empty($filters)): ?>
    <div class="filter-info">
        <strong>🔍 Filter yang diterapkan:</strong>
        <?php 
        $filterText = [];
        if (!empty($filters['kondisi'])) {
            $filterText[] = "Kondisi: " . ucfirst($filters['kondisi']);
        }
        if (!empty($filters['lokasi'])) {
            $filterText[] = "Lokasi: " . htmlspecialchars($filters['lokasi']);
        }
        echo implode(' | ', $filterText);
        ?>
    </div>
    <?php endif; ?>
    
    <div class="summary">
        <table>
            <tr>
                <th colspan="4">📈 Ringkasan Statistik Barang</th>
            </tr>
            <tr>
                <th>Total Barang</th>
                <th>Kondisi Baik</th>
                <th>Kondisi Rusak</th>
                <th>Kondisi Hilang</th>
            </tr>
            <tr>
                <td><?php echo number_format($statistik['total']); ?> Item</td>
                <td><?php echo number_format($statistik['baik']); ?> Item</td>
                <td><?php echo number_format($statistik['rusak']); ?> Item</td>
                <td><?php echo number_format($statistik['hilang']); ?> Item</td>
            </tr>
        </table>
    </div>
    
    <table>
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="15%">Kode Barang</th>
                <th width="25%">Nama Barang</th>
                <th width="10%">Jumlah</th>
                <th width="15%">Lokasi</th>
                <th width="15%">Kondisi</th>
                <th width="15%">Tanggal Masuk</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($barang) > 0): ?>
                <?php $no = 1; ?>
                <?php foreach ($barang as $item): ?>
                    <tr>
                        <td class="text-center"><strong><?php echo $no++; ?></strong></td>
                        <td><strong><?php echo htmlspecialchars($item['kode_barang']); ?></strong></td>
                        <td><?php echo htmlspecialchars($item['nama_barang']); ?></td>
                        <td class="text-center" style="font-weight: bold;"><?php echo number_format($item['jumlah']); ?></td>
                        <td><?php echo htmlspecialchars($item['lokasi']); ?></td>
                        <td class="text-center">
                            <span class="condition-<?php echo $item['kondisi']; ?>">
                                <?php 
                                $icon = '';
                                if ($item['kondisi'] == 'baik') $icon = '✅ ';
                                if ($item['kondisi'] == 'rusak') $icon = '⚠️ ';
                                if ($item['kondisi'] == 'hilang') $icon = '❌ ';
                                echo $icon . ucfirst($item['kondisi']); 
                                ?>
                            </span>
                        </td>
                        <td class="text-center"><?php echo date('d M Y', strtotime($item['tanggal_masuk'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-state-icon">📦</div>
                            <h3>Tidak ada data barang</h3>
                            <p>Silakan sesuaikan filter pencarian atau tambah data barang baru.</p>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak oleh: <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong> (<?php echo $_SESSION['role']; ?>)</p>
        <p>Pada: <?php echo date('d/m/Y H:i:s'); ?></p>
        <p>Sistem Inventaris Barang © <?php echo date('Y'); ?></p>
    </div>
    
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Laporan</button>
        <button onclick="window.close()" class="btn btn-close">❌ Tutup Jendela</button>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-print jika diinginkan
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('autoprint') === 'true') {
            setTimeout(() => {
                window.print();
            }, 500);
        }
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+P untuk print
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
            // Escape untuk close
            if (e.key === 'Escape') {
                window.close();
            }
        });
        
        // Improved print functionality
        const printBtn = document.querySelector('.btn-print');
        if (printBtn) {
            printBtn.addEventListener('click', function() {
                // Add loading indicator
                this.innerHTML = '⏳ Mempersiapkan cetakan...';
                this.disabled = true;
                
                setTimeout(() => {
                    window.print();
                    this.innerHTML = '🖨️ Cetak Laporan';
                    this.disabled = false;
                }, 500);
            });
        }
    });
    
    // After print callback
    window.onafterprint = function() {
        const printBtn = document.querySelector('.btn-print');
        if (printBtn) {
            printBtn.innerHTML = '🖨️ Cetak Laporan';
            printBtn.disabled = false;
        }
    };
    </script>
</body>
</html>