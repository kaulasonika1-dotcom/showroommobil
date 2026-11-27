<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    mysqli_query($koneksi, "DELETE FROM tb_penjualan WHERE id_penjualan = $id");
}

header('Location: index.php?msg=' . urlencode('Transaksi berhasil dihapus.'));
exit;
