<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $check = mysqli_query($koneksi, "SELECT COUNT(*) c FROM tb_penjualan WHERE id_customer = $id");
    $count = mysqli_fetch_assoc($check)['c'];

    if ($count > 0) {
        header('Location: index.php?msg=' . urlencode('Tidak bisa menghapus: customer ini masih memiliki riwayat penjualan.'));
        exit;
    }

    mysqli_query($koneksi, "DELETE FROM tb_customer WHERE id_customer = $id");
}

header('Location: index.php?msg=' . urlencode('Data customer berhasil dihapus.'));
exit;
