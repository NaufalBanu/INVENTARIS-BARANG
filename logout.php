<?php
// File: logout.php
require_once __DIR__ . '/config/functions.php';

if (isLoggedIn()) {
    addLog('Logout dari sistem');
}

session_destroy();
redirect('login.php');
?>