// File: assets/js/script.js
document.addEventListener('DOMContentLoaded', function() {
    // Konfirmasi sebelum menghapus
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });
    
    // Auto-hide alert setelah 5 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
    
    // Tanggal otomatis untuk form tambah barang
    const tanggalMasuk = document.getElementById('tanggal_masuk');
    if (tanggalMasuk && !tanggalMasuk.value) {
        const today = new Date().toISOString().split('T')[0];
        tanggalMasuk.value = today;
    }
});