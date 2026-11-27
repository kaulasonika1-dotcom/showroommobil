<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    if ($id === (int)$_SESSION['id_staff']) {
        header('Location: index.php?msg=' . urlencode('Tidak bisa menghapus akun yang sedang Anda gunakan.'));
        exit;
    }
    mysqli_query($koneksi, "DELETE FROM tb_admin WHERE id_staff = $id");
}

header('Location: index.php?msg=' . urlencode('Akun admin berhasil dihapus.'));
exit;
