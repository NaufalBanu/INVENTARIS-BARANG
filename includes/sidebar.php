<?php
// File: includes/sidebar.php

// ambil nama file yg sedang dibuka
$current_page = basename($_SERVER['PHP_SELF']);

function base_url($path = '') {
    return 'http://localhost/inventaris-app/' . ltrim($path, '/');
}

?>
<aside class="sidebar">
    <nav class="main-nav">
        <ul>
            <li>
                <a href="<?php echo base_url('dashboard.php'); ?>" 
                   class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                   Dashboard
                </a>
            </li>

            <li>
                <a href="<?php echo base_url('modules/barang/index.php'); ?>" 
                   class="<?php echo strpos($_SERVER['REQUEST_URI'], 'barang') !== false ? 'active' : ''; ?>">
                   Manajemen Barang
                </a>
            </li>

            <li>
                <a href="<?php echo base_url('modules/laporan/index.php'); ?>" 
                   class="<?php echo strpos($_SERVER['REQUEST_URI'], 'laporan') !== false ? 'active' : ''; ?>">
                   Laporan
                </a>
            </li>

            <?php if (isAdmin()): ?>
            <li>
                <a href="<?php echo base_url('modules/user/index.php'); ?>" 
                   class="<?php echo strpos($_SERVER['REQUEST_URI'], 'user') !== false ? 'active' : ''; ?>">
                   Manajemen Pengguna
                </a>
            </li>
            <?php endif; ?>

            <li>
                <a href="<?php echo base_url('modules/logs/index.php'); ?>" 
                   class="<?php echo strpos($_SERVER['REQUEST_URI'], 'logs') !== false ? 'active' : ''; ?>">
                   Log Aktivitas
                </a>
            </li>
        </ul>
    </nav>
</aside>
