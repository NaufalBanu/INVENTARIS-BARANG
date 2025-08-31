<?php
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

// Fungsi untuk mendapatkan statistik barang
function getStatistikBarangExport() {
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

$statistik = getStatistikBarangExport();

// Generate filename dengan info filter
$filename = "Laporan_Inventaris_" . date('Ymd_His');
if (!empty($filters['kondisi'])) {
    $filename .= "_" . $filters['kondisi'];
}
if (!empty($filters['lokasi'])) {
    $filename .= "_" . substr(str_replace(' ', '_', $filters['lokasi']), 0, 10);
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=" . $filename . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin-bottom: 5px; color: #2c3e50; }
        .header p { margin-top: 0; color: #7f8c8d; }
        .summary { margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 5px; }
        .summary table { width: 100%; border-collapse: collapse; }
        .summary th, .summary td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        .summary th { background-color: #2c3e50; color: white; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #34495e; color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:hover { background-color: #e9ecef; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; font-size: 12px; color: #7f8c8d; }
        .condition-baik { background-color: #d4edda; color: #155724; }
        .condition-rusak { background-color: #fff3cd; color: #856404; }
        .condition-hilang { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN INVENTARIS BARANG</h1>
        <p>Sistem Manajemen Inventaris - <?php echo date('d F Y H:i:s'); ?></p>
    </div>
    
    <div class="summary">
        <table>
            <tr>
                <th colspan="4">Ringkasan Kondisi Barang</th>
            </tr>
            <tr>
                <th>Total Barang</th>
                <th>Kondisi Baik</th>
                <th>Kondisi Rusak</th>
                <th>Kondisi Hilang</th>
            </tr>
            <tr>
                <td style="font-size: 18px; font-weight: bold; color: #2c3e50;"><?php echo number_format($statistik['total']); ?></td>
                <td style="font-size: 18px; font-weight: bold; color: #27ae60;"><?php echo number_format($statistik['baik']); ?></td>
                <td style="font-size: 18px; font-weight: bold; color: #f39c12;"><?php echo number_format($statistik['rusak']); ?></td>
                <td style="font-size: 18px; font-weight: bold; color: #e74c3c;"><?php echo number_format($statistik['hilang']); ?></td>
            </tr>
        </table>
    </div>
    
    <?php if (!empty($filters)): ?>
    <div style="margin-bottom: 15px; padding: 10px; background: #e3f2fd; border-radius: 5px;">
        <strong>Filter yang diterapkan:</strong>
        <?php 
        $filterText = [];
        if (!empty($filters['kondisi'])) {
            $filterText[] = "Kondisi: " . ucfirst($filters['kondisi']);
        }
        if (!empty($filters['lokasi'])) {
            $filterText[] = "Lokasi: " . $filters['lokasi'];
        }
        echo implode(' | ', $filterText);
        ?>
    </div>
    <?php endif; ?>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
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
                        <td class="text-center"><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($item['kode_barang']); ?></strong></td>
                        <td><?php echo htmlspecialchars($item['nama_barang']); ?></td>
                        <td class="text-center" style="font-weight: bold;"><?php echo number_format($item['jumlah']); ?></td>
                        <td><?php echo htmlspecialchars($item['lokasi']); ?></td>
                        <td class="text-center">
                            <span class="condition-<?php echo $item['kondisi']; ?>" style="padding: 5px 10px; border-radius: 15px; font-weight: bold;">
                                <?php 
                                $icon = '';
                                if ($item['kondisi'] == 'baik') $icon = '✓ ';
                                if ($item['kondisi'] == 'rusak') $icon = '⚠ ';
                                if ($item['kondisi'] == 'hilang') $icon = '✗ ';
                                echo $icon . ucfirst($item['kondisi']); 
                                ?>
                            </span>
                        </td>
                        <td class="text-center"><?php echo date('d M Y', strtotime($item['tanggal_masuk'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px; color: #7f8c8d;">
                        <div style="font-size: 18px; margin-bottom: 10px;">📦</div>
                        <h3 style="margin: 10px 0; color: #2c3e50;">Tidak ada data barang</h3>
                        <p>Silakan sesuaikan filter pencarian atau tambah data barang baru.</p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak oleh: <?php echo $_SESSION['nama_lengkap']; ?> (<?php echo $_SESSION['role']; ?>)</p>
        <p>Pada: <?php echo date('d/m/Y H:i:s'); ?></p>
        <p>Sistem Inventaris Barang © <?php echo date('Y'); ?></p>
    </div>
</body>
</html>