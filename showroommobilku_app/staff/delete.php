<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $checkPenjualan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) c FROM tb_penjualan WHERE id_staff = $id"))['c'];
    $checkAdmin = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) c FROM tb_admin WHERE id_staff = $id"))['c'];

    if ($checkPenjualan > 0) {
        header('Location: index.php?msg=' . urlencode('Tidak bisa menghapus: staff ini masih memiliki riwayat penjualan.'));
        exit;
    }
    if ($checkAdmin > 0) {
        header('Location: index.php?msg=' . urlencode('Tidak bisa menghapus: staff ini masih memiliki akun admin terkait. Hapus akun admin terlebih dahulu.'));
        exit;
    }

    mysqli_query($koneksi, "DELETE FROM tb_staff WHERE id_staff = $id");
}

header('Location: index.php?msg=' . urlencode('Data staff berhasil dihapus.'));
exit;
