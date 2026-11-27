<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $check = mysqli_query($koneksi, "SELECT COUNT(*) c FROM tb_penjualan WHERE id_mobil = $id");
    $count = mysqli_fetch_assoc($check)['c'];

    if ($count > 0) {
        header('Location: index.php?msg=' . urlencode('Tidak bisa menghapus: mobil ini masih memiliki riwayat penjualan.'));
        exit;
    }

    mysqli_query($koneksi, "DELETE FROM tb_kategori_mobil WHERE id_mobil = $id");
}

header('Location: index.php?msg=' . urlencode('Data mobil berhasil dihapus.'));
exit;
