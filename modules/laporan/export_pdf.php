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

// Fungsi untuk mendapatkan statistik barang (ditambahkan langsung di file ini)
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

// Cek jika FPDF tersedia, jika tidak gunakan fallback
if (file_exists('../../assets/fpdf/fpdf.php')) {
    require_once('../../assets/fpdf/fpdf.php');
    
    class PDF extends FPDF
    {
        // Page header
        function Header()
        {
            // Logo (jika ada)
            if (file_exists('../../assets/images/logo.png')) {
                $this->Image('../../assets/images/logo.png', 10, 6, 30);
            }
            
            // Arial bold 15
            $this->SetFont('Arial', 'B', 15);
            
            // Move to the right
            $this->Cell(80);
            
            // Title
            $this->Cell(30, 10, 'Laporan Inventaris Barang', 0, 0, 'C');
            
            // Line break
            $this->Ln(20);
        }

        // Page footer
        function Footer()
        {
            // Position at 1.5 cm from bottom
            $this->SetY(-15);
            
            // Arial italic 8
            $this->SetFont('Arial', 'I', 8);
            
            // Page number
            $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
        }
    }

    // Instanciation of inherited class
    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetFont('Times', '', 12);

    // Judul laporan
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'LAPORAN INVENTARIS BARANG', 0, 1, 'C');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 7, 'Sistem Manajemen Inventaris', 0, 1, 'C');
    $pdf->Ln(5);

    // Info filter jika ada
    if (!empty($filters)) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 7, 'Filter yang diterapkan:', 0, 1);
        $pdf->SetFont('Arial', '', 11);
        
        $filterText = [];
        if (!empty($filters['kondisi'])) {
            $filterText[] = "Kondisi: " . ucfirst($filters['kondisi']);
        }
        if (!empty($filters['lokasi'])) {
            $filterText[] = "Lokasi: " . $filters['lokasi'];
        }
        
        $pdf->Cell(0, 7, implode(' | ', $filterText), 0, 1);
        $pdf->Ln(5);
    }

    // Ringkasan
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Ringkasan Kondisi Barang', 0, 1);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 7, 'Total Barang: ' . number_format($statistik['total']), 0, 1);
    $pdf->Cell(0, 7, 'Kondisi Baik: ' . number_format($statistik['baik']), 0, 1);
    $pdf->Cell(0, 7, 'Kondisi Rusak: ' . number_format($statistik['rusak']), 0, 1);
    $pdf->Cell(0, 7, 'Kondisi Hilang: ' . number_format($statistik['hilang']), 0, 1);
    $pdf->Ln(10);

    // Tabel data
    $pdf->SetFont('Arial', 'B', 11);
    
    // Set column widths
    $w = array(10, 30, 50, 20, 40, 25, 30);
    
    // Header
    $header = array('No', 'Kode Barang', 'Nama Barang', 'Jumlah', 'Lokasi', 'Kondisi', 'Tgl Masuk');
    for($i = 0; $i < count($header); $i++) {
        $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C');
    }
    $pdf->Ln();
    
    // Data
    $pdf->SetFont('Arial', '', 10);
    $no = 1;
    foreach($barang as $item) {
        // Check if we need a new page
        if ($pdf->GetY() > 250) {
            $pdf->AddPage();
            // Print header again on new page
            $pdf->SetFont('Arial', 'B', 11);
            for($i = 0; $i < count($header); $i++) {
                $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C');
            }
            $pdf->Ln();
            $pdf->SetFont('Arial', '', 10);
        }
        
        $pdf->Cell($w[0], 6, $no++, 1, 0, 'C');
        $pdf->Cell($w[1], 6, $item['kode_barang'], 1, 0, 'C');
        $pdf->Cell($w[2], 6, $item['nama_barang'], 1, 0);
        $pdf->Cell($w[3], 6, $item['jumlah'], 1, 0, 'C');
        $pdf->Cell($w[4], 6, $item['lokasi'], 1, 0);
        $pdf->Cell($w[5], 6, ucfirst($item['kondisi']), 1, 0, 'C');
        $pdf->Cell($w[6], 6, date('d M Y', strtotime($item['tanggal_masuk'])), 1, 1, 'C');
    }

    // Footer info
    $pdf->Ln(10);
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(0, 7, 'Dicetak oleh: ' . $_SESSION['nama_lengkap'] . ' (' . $_SESSION['role'] . ')', 0, 1, 'R');
    $pdf->Cell(0, 7, 'Pada: ' . date('d/m/Y H:i:s'), 0, 1, 'R');
    $pdf->Cell(0, 7, 'Sistem Inventaris Barang © ' . date('Y'), 0, 1, 'R');

    $pdf->Output('D', $filename . '.pdf');
    
} else {
    // Fallback ke HTML jika FPDF tidak tersedia
    header("Content-Type: text/html");
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Error - FPDF Not Installed</title>
        <style>
            body { 
                font-family: Arial, sans-serif; 
                margin: 50px; 
                text-align: center; 
                background: #f8f9fa;
            }
            .error-container { 
                background: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                max-width: 600px;
                margin: 0 auto;
            }
            .error-icon {
                font-size: 48px;
                color: #e74c3c;
                margin-bottom: 20px;
            }
            h2 {
                color: #2c3e50;
                margin-bottom: 15px;
            }
            p {
                color: #7f8c8d;
                margin-bottom: 15px;
                line-height: 1.6;
            }
            .btn {
                display: inline-block;
                padding: 12px 24px;
                background: #3498db;
                color: white;
                text-decoration: none;
                border-radius: 5px;
                margin: 10px;
                font-weight: bold;
            }
            .btn:hover {
                background: #2980b9;
            }
        </style>
    </head>
    <body>
        <div class='error-container'>
            <div class='error-icon'>⚠️</div>
            <h2>Library FPDF Tidak Ditemukan</h2>
            <p>Fitur export PDF membutuhkan library FPDF yang belum terinstall.</p>
            <p>Silakan download FPDF dari link berikut dan letakkan di folder <code>assets/fpdf/</code>:</p>
            <p>
                <a href='http://www.fpdf.org/' target='_blank' class='btn'>Download FPDF</a>
            </p>
            <p>Atau gunakan fitur export Excel yang tersedia.</p>
            <p>
                <a href='javascript:history.back()' class='btn'>Kembali</a>
                <a href='export_excel.php?<?php echo http_build_query($_GET); ?>' class='btn'>Export Excel</a>
            </p>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>