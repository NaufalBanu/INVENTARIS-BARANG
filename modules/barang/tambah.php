<?php
$page_title = 'Tambah Barang - Sistem Inventaris';
require_once '../../config/functions.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $lokasi = $_POST['lokasi'];
    $kondisi = $_POST['kondisi'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    
    global $pdo;
    
    // Validasi kode barang unik
    $sql = "SELECT id FROM barang WHERE kode_barang = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$kode_barang]);
    
    if ($stmt->rowCount() > 0) {
        $error = "Kode barang sudah digunakan!";
    } else {
        $sql = "INSERT INTO barang (kode_barang, nama_barang, jumlah, lokasi, kondisi, tanggal_masuk, created_by) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$kode_barang, $nama_barang, $jumlah, $lokasi, $kondisi, $tanggal_masuk, $_SESSION['user_id']])) {
            $barang_id = $pdo->lastInsertId();
            addLog('Menambah barang: ' . $nama_barang, 'barang', $barang_id);
            
            $_SESSION['success'] = 'Barang berhasil ditambahkan!';
            redirect('index.php');
        } else {
            $error = "Gagal menambahkan barang!";
        }
    }
}
?>

<style>
/* Styles for Tambah Barang Page */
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
    transition: all 0.3s ease;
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

/* Input icons */
.input-with-icon {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #7f8c8d;
    font-size: 16px;
}

.input-with-icon input {
    padding-left: 45px;
}

/* Help text */
.help-text {
    color: #7f8c8d;
    font-size: 12px;
    margin-top: 5px;
    display: block;
}

/* Required field indicator */
.required::after {
    content: " *";
    color: #e74c3c;
}

/* Preview card */
.preview-card {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-top: 20px;
    border-left: 4px solid #3498db;
}

.preview-card h4 {
    color: #2c3e50;
    margin-bottom: 10px;
}

.preview-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
    font-size: 14px;
}

.preview-label {
    color: #7f8c8d;
    font-weight: 600;
}

.preview-value {
    color: #2c3e50;
}
</style>

<main class="main-content">
    <div class="content-header">
        <h2>Tambah Barang Baru</h2>
        <a href="index.php" class="btn btn-back">← Kembali ke Daftar Barang</a>
    </div>
    
    <div class="content-body">
        <div class="form-container">
            <div class="form-header">
                <h2>➕ Tambah Barang Inventaris</h2>
                <p>Tambahkan barang baru ke dalam sistem inventaris</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="tambahBarangForm">
                <div class="form-group">
                    <label for="kode_barang" class="required">
                        📦 Kode Barang
                    </label>
                    <div class="input-with-icon">
                        <span class="input-icon">#</span>
                        <input type="text" id="kode_barang" name="kode_barang" 
                               required pattern="[A-Z0-9\-_]{3,20}"
                               title="Kode barang harus terdiri dari huruf besar, angka, dash, atau underscore (3-20 karakter)"
                               oninput="generatePreview()">
                    </div>
                    <span class="help-text">Contoh: B001, EQ-2023, ITM_001</span>
                </div>
                
                <div class="form-group">
                    <label for="nama_barang" class="required">
                        🏷️ Nama Barang
                    </label>
                    <div class="input-with-icon">
                        <span class="input-icon">📝</span>
                        <input type="text" id="nama_barang" name="nama_barang" 
                               required minlength="3" maxlength="100"
                               oninput="generatePreview()">
                    </div>
                    <span class="help-text">Masukkan nama lengkap barang</span>
                </div>
                
                <div class="form-group">
                    <label for="jumlah" class="required">
                        🔢 Jumlah
                    </label>
                    <div class="input-with-icon">
                        <span class="input-icon">📊</span>
                        <input type="number" id="jumlah" name="jumlah" min="1" max="1000" 
                               required oninput="validity.valid||(value=''); generatePreview()">
                    </div>
                    <span class="help-text">Masukkan jumlah barang (minimal 1)</span>
                </div>
                
                <div class="form-group">
                    <label for="lokasi" class="required">
                        📍 Lokasi Penyimpanan
                    </label>
                    <div class="input-with-icon">
                        <span class="input-icon">🏢</span>
                        <input type="text" id="lokasi" name="lokasi" 
                               required minlength="3" maxlength="100"
                               oninput="generatePreview()">
                    </div>
                    <span class="help-text">Contoh: Gudang A, Rak B1, Ruang Server</span>
                </div>
                
                <div class="form-group">
                    <label for="kondisi" class="required">
                        🎯 Kondisi Barang
                    </label>
                    <select id="kondisi" name="kondisi" required onchange="generatePreview()">
                        <option value="baik">
                            <span class="status-indicator status-baik"></span> Baik
                        </option>
                        <option value="rusak">
                            <span class="status-indicator status-rusak"></span> Rusak
                        </option>
                        <option value="hilang">
                            <span class="status-indicator status-hilang"></span> Hilang
                        </option>
                    </select>
                    <span class="help-text">Pilih kondisi barang saat ini</span>
                </div>
                
                <div class="form-group">
                    <label for="tanggal_masuk" class="required">
                        📅 Tanggal Masuk
                    </label>
                    <div class="input-with-icon">
                        <span class="input-icon">📅</span>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk" 
                               required max="<?php echo date('Y-m-d'); ?>"
                               onchange="generatePreview()">
                    </div>
                    <span class="help-text">Pilih tanggal ketika barang masuk inventaris</span>
                </div>
                
                <!-- Preview Section -->
                <div class="preview-card" id="previewSection" style="display: none;">
                    <h4>📋 Preview Barang</h4>
                    <div class="preview-item">
                        <span class="preview-label">Kode:</span>
                        <span class="preview-value" id="previewKode">-</span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Nama:</span>
                        <span class="preview-value" id="previewNama">-</span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Jumlah:</span>
                        <span class="preview-value" id="previewJumlah">-</span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Lokasi:</span>
                        <span class="preview-value" id="previewLokasi">-</span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Kondisi:</span>
                        <span class="preview-value" id="previewKondisi">-</span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Tanggal Masuk:</span>
                        <span class="preview-value" id="previewTanggal">-</span>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        💾 Simpan Barang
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
    const form = document.getElementById('tambahBarangForm');
    
    // Set default date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal_masuk').value = today;
    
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
            generatePreview();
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
    
    // Generate initial preview
    generatePreview();
});

function generatePreview() {
    const kode = document.getElementById('kode_barang').value;
    const nama = document.getElementById('nama_barang').value;
    const jumlah = document.getElementById('jumlah').value;
    const lokasi = document.getElementById('lokasi').value;
    const kondisi = document.getElementById('kondisi').value;
    const tanggal = document.getElementById('tanggal_masuk').value;
    
    const previewSection = document.getElementById('previewSection');
    
    // Show/hide preview based on whether any field has value
    if (kode || nama || jumlah || lokasi) {
        previewSection.style.display = 'block';
        
        // Update preview values
        document.getElementById('previewKode').textContent = kode || '-';
        document.getElementById('previewNama').textContent = nama || '-';
        document.getElementById('previewJumlah').textContent = jumlah ? jumlah + ' unit' : '-';
        document.getElementById('previewLokasi').textContent = lokasi || '-';
        
        // Format kondisi
        let kondisiText = '-';
        if (kondisi === 'baik') kondisiText = '✅ Baik';
        if (kondisi === 'rusak') kondisiText = '⚠️ Rusak';
        if (kondisi === 'hilang') kondisiText = '❌ Hilang';
        document.getElementById('previewKondisi').textContent = kondisiText;
        
        // Format tanggal
        let tanggalText = '-';
        if (tanggal) {
            const dateObj = new Date(tanggal);
            tanggalText = dateObj.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }
        document.getElementById('previewTanggal').textContent = tanggalText;
    } else {
        previewSection.style.display = 'none';
    }
}

// Auto-generate kode barang suggestion
document.getElementById('nama_barang').addEventListener('blur', function() {
    const kodeInput = document.getElementById('kode_barang');
    const nama = this.value.trim();
    
    if (nama && !kodeInput.value) {
        // Generate simple code from name
        const words = nama.split(' ');
        let code = '';
        
        if (words.length >= 2) {
            code = words[0].substring(0, 2).toUpperCase() + 
                   words[1].substring(0, 2).toUpperCase();
        } else if (words.length === 1) {
            code = words[0].substring(0, 4).toUpperCase();
        }
        
        if (code) {
            // Add timestamp for uniqueness
            const timestamp = new Date().getTime().toString().substr(-3);
            kodeInput.value = code + '-' + timestamp;
            generatePreview();
        }
    }
});
</script>

<?php
require_once '../../includes/footer.php';
?>