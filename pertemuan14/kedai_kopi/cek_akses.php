<?php
include_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

function batasiRole($role_diizinkan = []) {
    if (!in_array($_SESSION['role'], $role_diizinkan)) {
        echo "<script>
            alert('Akses Ditolak! Peran Anda (" . strtoupper($_SESSION['role']) . ") tidak memiliki izin membuka halaman ini.');
            window.location.href = 'riwayat.php';
        </script>";
        exit;
    }
}
?>