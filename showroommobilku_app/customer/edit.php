<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'customer';
$PAGE_TITLE = 'Edit Customer';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

$row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_customer WHERE id_customer = $id"));
if (!$row) {
    header('Location: index.php?msg=' . urlencode('Data customer tidak ditemukan.'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_baru = (int) $_POST['id_customer'];
    $nama    = clean($koneksi, $_POST['nama_customer']);
    $telp    = clean($koneksi, $_POST['no_telp']);
    $alamat  = clean($koneksi, $_POST['alamat_customer']);

    if ($id_baru <= 0) {
        $error = 'ID Customer tidak boleh kosong.';
    } else {
        $sql = "UPDATE tb_customer SET id_customer=$id_baru, nama_customer='$nama', no_telp='$telp', alamat_customer='$alamat' WHERE id_customer = $id";
        if (mysqli_query($koneksi, $sql)) {
            header('Location: index.php?msg=' . urlencode('Data customer berhasil diperbarui.'));
            exit;
        } else {
            $error = 'Gagal memperbarui data: ' . mysqli_error($koneksi);
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Customer</div>
    <h1>Edit Customer</h1>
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
        <label>ID Customer</label>
        <input type="number" name="id_customer" value="<?= htmlspecialchars($row['id_customer']) ?>" required>
      </div>
      <div class="field">
        <label>Nama Customer</label>
        <input type="text" name="nama_customer" value="<?= htmlspecialchars($row['nama_customer']) ?>" required>
      </div>
      <div class="field">
        <label>No. Telepon</label>
        <input type="text" name="no_telp" value="<?= htmlspecialchars($row['no_telp']) ?>">
      </div>
      <div class="field full">
        <label>Alamat</label>
        <input type="text" name="alamat_customer" value="<?= htmlspecialchars($row['alamat_customer']) ?>">
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-gold">Perbarui Data</button>
      <a href="index.php" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
