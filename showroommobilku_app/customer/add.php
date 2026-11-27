<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'customer';
$PAGE_TITLE = 'Tambah Customer';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = clean($koneksi, $_POST['nama_customer']);
    $telp    = clean($koneksi, $_POST['no_telp']);
    $alamat  = clean($koneksi, $_POST['alamat_customer']);

    if ($nama !== '') {
        $sql = "INSERT INTO tb_customer (nama_customer, no_telp, alamat_customer) VALUES ('$nama','$telp','$alamat')";
        if (mysqli_query($koneksi, $sql)) {
            header('Location: index.php?msg=' . urlencode('Customer berhasil ditambahkan.'));
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
        }
    } else {
        $error = 'Nama customer wajib diisi.';
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Customer</div>
    <h1>Tambah Customer</h1>
  </div>
  <a href="index.php" class="btn btn-outline">&larr; Kembali</a>
</div>

<?php if ($error): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
  <form method="POST">
    <div class="form-grid">
      <div class="field">
        <label>Nama Customer</label>
        <input type="text" name="nama_customer" placeholder="cth: budi_santoso" required>
      </div>
      <div class="field">
        <label>No. Telepon</label>
        <input type="text" name="no_telp" placeholder="cth: 08123456789">
      </div>
      <div class="field full">
        <label>Alamat</label>
        <input type="text" name="alamat_customer" placeholder="cth: jakarta">
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-gold">Simpan Data</button>
      <a href="index.php" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
