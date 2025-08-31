<?php
$page_title = 'Edit Barang - Sistem Inventaris';
require_once '../../config/functions.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = $_GET['id'];
global $pdo;

// Ambil data barang
$sql = "SELECT * FROM barang WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$barang = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$barang) {
    $_SESSION['error'] = 'Data barang tidak ditemukan!';
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $lokasi = $_POST['lokasi'];
    $kondisi = $_POST['kondisi'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    
    // Validasi kode barang unik (kecuali untuk data ini)
    $sql = "SELECT id FROM barang WHERE kode_barang = ? AND id != ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$kode_barang, $id]);
    
    if ($stmt->rowCount() > 0) {
        $error = "Kode barang sudah digunakan!";
    } else {
        $sql = "UPDATE barang SET kode_barang = ?, nama_barang = ?, jumlah = ?, lokasi = ?, kondisi = ?, tanggal_masuk = ? 
                WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$kode_barang, $nama_barang, $jumlah, $lokasi, $kondisi, $tanggal_masuk, $id])) {
            addLog('Mengubah barang: ' . $nama_barang, 'barang', $id);
            
            $_SESSION['success'] = 'Barang berhasil diupdate!';
            redirect('index.php');
        } else {
            $error = "Gagal mengupdate barang!";
        }
    }
}
?>

<style>
/* Styles for Edit Barang Page */
.content-body {
    padding: 20px;
    background: #f8f9fa;
    min-height: calc(100vh - 150px);
    display: flex;
    justify-content: center;
}

.form-container {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 600px;
}

.form-header {
    text-align: center;
    margin-bottom: 30px;
}

.form-header h2 {
    color: #2c3e50;
    margin-bottom: 10px;
    font-size: 28px;
}

.form-header p {
    color: #7f8c8d;
    font-size: 16px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 14px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.3s ease;
    background: #fafafa;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #3498db;
    background: white;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.form-group input[type="number"] {
    -moz-appearance: textfield;
}

.form-group input[type="number"]::-webkit-outer-spin-button,
.form-group input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.alert {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-error {
    background: #fee;
    border: 1px solid #f5c6cb;
    color: #721c24;
}

.alert-success {
    background: #efffef;
    border: 1px solid #c3e6cb;
    color: #155724;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.btn {
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn-primary {
    background: linear-gradient(135deg, #27ae60, #229954);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #229954, #1e7e34);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(39, 174, 96, 0.3);
}

.btn-cancel {
    background: #95a5a6;
    color: white;
}

.btn-cancel:hover {
    background: #7f8c8d;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(149, 165, 166, 0.3);
}

.btn-back {
    background: #3498db;
    color: white;
    padding: 10px 20px;
    margin-bottom: 20px;
}

.btn-back:hover {
    background: #2980b9;
    transform: translateY(-2px);
}

/* Status indicators */
.status-indicator {
    display: inline-block;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-right: 8px;
}

.status-baik { background: #27ae60; }
.status-rusak { background: #f39c12; }
.status-hilang { background: #e74c3c; }

/* Responsive Design */
@media (max-width: 768px) {
    .form-container {
        padding: 20px;
        margin: 10px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
    }
    
    .content-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.form-container {
    animation: fadeIn 0.5s ease;
}

/* Form validation styles */
.form-group input:invalid {
    border-color: #e74c3c;
}

.form-group input:valid {
    border-color: #27ae60;
}

/* Custom select styling */
.form-group select {
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232c3e50' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 16px;
    padding-right: 45px;
}
</style>

<main class="main-content">
    <div class="content-header">
        <h2>Edit Data Barang</h2>
        <a href="index.php" class="btn btn-back">← Kembali ke Daftar Barang</a>
    </div>
    
    <div class="content-body">
        <div class="form-container">
            <div class="form-header">
                <h2>Edit Barang Inventaris</h2>
                <p>Perbarui informasi barang yang sudah ada dalam sistem</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="editBarangForm">
                <div class="form-group">
                    <label for="kode_barang">
                        📦 Kode Barang *
                    </label>
                    <input type="text" id="kode_barang" name="kode_barang" 
                           value="<?php echo htmlspecialchars($barang['kode_barang']); ?>" 
                           required pattern="[A-Z0-9]{3,20}"
                           title="Kode barang harus terdiri dari huruf dan angka (3-20 karakter)">
                    <small style="color: #7f8c8d; font-size: 12px; display: block; margin-top: 5px;">
                        Contoh: B001, EQ-2023, ITM-001
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="nama_barang">
                        🏷️ Nama Barang *
                    </label>
                    <input type="text" id="nama_barang" name="nama_barang" 
                           value="<?php echo htmlspecialchars($barang['nama_barang']); ?>" 
                           required minlength="3" maxlength="100">
                </div>
                
                <div class="form-group">
                    <label for="jumlah">
                        🔢 Jumlah *
                    </label>
                    <input type="number" id="jumlah" name="jumlah" min="1" max="1000" 
                           value="<?php echo htmlspecialchars($barang['jumlah']); ?>" 
                           required oninput="validity.valid||(value='');">
                    <small style="color: #7f8c8d; font-size: 12px; display: block; margin-top: 5px;">
                        Masukkan jumlah barang (minimal 1)
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="lokasi">
                        📍 Lokasi Penyimpanan *
                    </label>
                    <input type="text" id="lokasi" name="lokasi" 
                           value="<?php echo htmlspecialchars($barang['lokasi']); ?>" 
                           required minlength="3" maxlength="100">
                    <small style="color: #7f8c8d; font-size: 12px; display: block; margin-top: 5px;">
                        Contoh: Gudang A, Rak B1, Ruang Server
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="kondisi">
                        🎯 Kondisi Barang *
                    </label>
                    <select id="kondisi" name="kondisi" required>
                        <option value="baik" <?php echo $barang['kondisi'] == 'baik' ? 'selected' : ''; ?>>
                            <span class="status-indicator status-baik"></span> Baik
                        </option>
                        <option value="rusak" <?php echo $barang['kondisi'] == 'rusak' ? 'selected' : ''; ?>>
                            <span class="status-indicator status-rusak"></span> Rusak
                        </option>
                        <option value="hilang" <?php echo $barang['kondisi'] == 'hilang' ? 'selected' : ''; ?>>
                            <span class="status-indicator status-hilang"></span> Hilang
                        </option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tanggal_masuk">
                        📅 Tanggal Masuk *
                    </label>
                    <input type="date" id="tanggal_masuk" name="tanggal_masuk" 
                           value="<?php echo htmlspecialchars($barang['tanggal_masuk']); ?>" 
                           required max="<?php echo date('Y-m-d'); ?>">
                    <small style="color: #7f8c8d; font-size: 12px; display: block; margin-top: 5px;">
                        Pilih tanggal ketika barang masuk inventaris
                    </small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        💾 Update Barang
                    </button>
                    <a href="index.php" class="btn btn-cancel">
                        ❌ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editBarangForm');
    
    // Real-time validation
    const inputs = form.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.checkValidity()) {
                this.style.borderColor = '#27ae60';
            }
        });
    });
    
    function validateField(field) {
        if (field.checkValidity()) {
            field.style.borderColor = '#27ae60';
        } else {
            field.style.borderColor = '#e74c3c';
        }
    }
    
    // Form submission validation
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.checkValidity()) {
                isValid = false;
                input.style.borderColor = '#e74c3c';
                input.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('⚠️ Silakan periksa kembali form yang diisi. Beberapa field tidak valid.');
        }
    });
    
    // Set maximum date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal_masuk').max = today;
});
</script>

<?php
require_once '../../includes/footer.php';
?>