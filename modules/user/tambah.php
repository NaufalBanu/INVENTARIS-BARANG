<?php
$page_title = 'Tambah Pengguna - Sistem Inventaris';
require_once '../../config/functions.php';

if (!isAdmin()) {
    $_SESSION['error'] = 'Akses ditolak! Halaman ini hanya untuk administrator.';
    redirect('../../dashboard.php');
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash('user123', PASSWORD_DEFAULT); // Password default
    $nama_lengkap = $_POST['nama_lengkap'];
    $role = $_POST['role'];
    
    global $pdo;
    
    // Validasi username unik
    $sql = "SELECT id FROM users WHERE username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);
    
    if ($stmt->rowCount() > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $sql = "INSERT INTO users (username, password, nama_lengkap, role) 
                VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$username, $password, $nama_lengkap, $role])) {
            $user_id = $pdo->lastInsertId();
            addLog('Menambah pengguna: ' . $username, 'users', $user_id);
            
            $_SESSION['success'] = 'Pengguna berhasil ditambahkan! Password default: user123';
            redirect('index.php');
        } else {
            $error = "Gagal menambahkan pengguna!";
        }
    }
}
?>

<style>
/* Styles for Tambah Pengguna Page */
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
    max-width: 500px;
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
.form-group select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: #fafafa;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #3498db;
    background: white;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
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

.form-info {
    background: #e8f4f8;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid #3498db;
    margin: 20px 0;
}

.form-info p {
    margin: 0;
    color: #2c3e50;
    font-size: 14px;
}

.form-info strong {
    color: #e74c3c;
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
    display: inline-flex;
    align-items: center;
    gap: 8px;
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

/* Role badges */
.role-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    margin-left: 8px;
}

.role-admin {
    background: #e3f2fd;
    color: #1976d2;
}

.role-staf {
    background: #e8f5e8;
    color: #27ae60;
}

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
        justify-content: center;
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

/* Password strength indicator */
.password-strength {
    height: 5px;
    background: #eee;
    border-radius: 3px;
    margin-top: 5px;
    overflow: hidden;
}

.strength-bar {
    height: 100%;
    width: 0%;
    transition: width 0.3s ease;
    border-radius: 3px;
}

.strength-weak { background: #e74c3c; width: 33%; }
.strength-medium { background: #f39c12; width: 66%; }
.strength-strong { background: #27ae60; width: 100%; }
</style>

<main class="main-content">
    <div class="content-header">
        <h2>Tambah Pengguna Baru</h2>
        <a href="index.php" class="btn btn-back">← Kembali ke Daftar Pengguna</a>
    </div>
    
    <div class="content-body">
        <div class="form-container">
            <div class="form-header">
                <h2>👥 Tambah Pengguna Sistem</h2>
                <p>Tambahkan pengguna baru ke dalam sistem inventaris</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="tambahUserForm">
                <div class="form-group">
                    <label for="username" class="required">
                        👤 Username
                    </label>
                    <div class="input-with-icon">
                        <span class="input-icon">@</span>
                        <input type="text" id="username" name="username" 
                               required pattern="[a-zA-Z0-9_]{3,20}"
                               title="Username harus terdiri dari huruf, angka, atau underscore (3-20 karakter)"
                               oninput="validateUsername()">
                    </div>
                    <span class="help-text">Contoh: johndoe, admin_01, staff2023</span>
                    <div id="usernameFeedback" style="font-size: 12px; margin-top: 5px;"></div>
                </div>
                
                <div class="form-group">
                    <label for="nama_lengkap" class="required">
                        🏷️ Nama Lengkap
                    </label>
                    <div class="input-with-icon">
                        <span class="input-icon">👤</span>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" 
                               required minlength="3" maxlength="100"
                               title="Masukkan nama lengkap pengguna">
                    </div>
                    <span class="help-text">Masukkan nama lengkap pengguna</span>
                </div>
                
                <div class="form-group">
                    <label for="role" class="required">
                        🎯 Role Pengguna
                    </label>
                    <select id="role" name="role" required onchange="updateRoleDescription()">
                        <option value="admin">👑 Administrator</option>
                        <option value="staf">👨‍💼 Staff</option>
                    </select>
                    <div id="roleDescription" style="font-size: 12px; color: #7f8c8d; margin-top: 5px;">
                        <strong>Administrator:</strong> Akses penuh ke semua fitur sistem
                    </div>
                </div>
                
                <div class="form-info">
                    <p>🔐 <strong>Informasi Password:</strong></p>
                    <p>Password default: <strong style="color: #e74c3c;">user123</strong></p>
                    <p>Pengguna dapat mengganti password setelah login pertama kali.</p>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        💾 Simpan Pengguna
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
    const form = document.getElementById('tambahUserForm');
    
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
});

function validateUsername() {
    const usernameInput = document.getElementById('username');
    const feedback = document.getElementById('usernameFeedback');
    
    if (usernameInput.value.length < 3) {
        feedback.innerHTML = '❌ Username terlalu pendek (min. 3 karakter)';
        feedback.style.color = '#e74c3c';
    } else if (!/^[a-zA-Z0-9_]+$/.test(usernameInput.value)) {
        feedback.innerHTML = '❌ Hanya boleh mengandung huruf, angka, dan underscore';
        feedback.style.color = '#e74c3c';
    } else {
        feedback.innerHTML = '✅ Username valid';
        feedback.style.color = '#27ae60';
    }
}

function updateRoleDescription() {
    const roleSelect = document.getElementById('role');
    const description = document.getElementById('roleDescription');
    
    if (roleSelect.value === 'admin') {
        description.innerHTML = '<strong>Administrator:</strong> Akses penuh ke semua fitur sistem termasuk manajemen pengguna';
    } else {
        description.innerHTML = '<strong>Staff:</strong> Akses terbatas untuk mengelola barang dan melihat laporan';
    }
}

// Generate username suggestion from name
document.getElementById('nama_lengkap').addEventListener('blur', function() {
    const usernameInput = document.getElementById('username');
    const nama = this.value.trim();
    
    if (nama && !usernameInput.value) {
        // Generate username from name
        const names = nama.toLowerCase().split(' ');
        let username = '';
        
        if (names.length >= 2) {
            username = names[0].charAt(0) + names[1];
        } else if (names.length === 1) {
            username = names[0];
        }
        
        // Remove non-alphanumeric characters
        username = username.replace(/[^a-z0-9]/g, '');
        
        if (username && username.length >= 3) {
            usernameInput.value = username;
            validateUsername();
        }
    }
});
</script>

<?php
require_once '../../includes/footer.php';
?>