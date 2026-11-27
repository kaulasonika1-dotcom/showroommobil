<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'staff';
$PAGE_TITLE = 'Edit Staff';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

$row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_staff WHERE id_staff = $id"));
if (!$row) {
    header('Location: index.php?msg=' . urlencode('Data staff tidak ditemukan.'));
    exit;
}

$posisiList = ['admin1','admin2','driver','leasing','sales_penjualan','sales_penjualan2'];
if (!in_array($row['posisi'], $posisiList)) { $posisiList[] = $row['posisi']; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_baru  = (int) $_POST['id_staff'];
    $nama     = clean($koneksi, $_POST['nama']);
    $telp     = clean($koneksi, $_POST['no_telp']);
    $posisi   = clean($koneksi, $_POST['posisi']);
    $alamat   = clean($koneksi, $_POST['alamat']);
    $gaji     = (float) str_replace(['.', ','], '', $_POST['gaji']);

    if ($id_baru <= 0) {
        $error = 'ID Staff tidak boleh kosong.';
    } else {
        $sql = "UPDATE tb_staff SET id_staff=$id_baru, nama='$nama', no_telp='$telp', posisi='$posisi', alamat='$alamat', gaji=$gaji WHERE id_staff = $id";
        if (mysqli_query($koneksi, $sql)) {
            header('Location: index.php?msg=' . urlencode('Data staff berhasil diperbarui.'));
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
    <div class="breadcrumb">Staff</div>
    <h1>Edit Staff</h1>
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
        <label>ID Staff</label>
        <input type="number" name="id_staff" value="<?= htmlspecialchars($row['id_staff']) ?>" required>
      </div>
      <div class="field">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>
      </div>
      <div class="field">
        <label>No. Telepon</label>
        <input type="text" name="no_telp" value="<?= htmlspecialchars($row['no_telp']) ?>">
      </div>
      <div class="field">
        <label>Posisi</label>
        <select name="posisi">
          <?php foreach ($posisiList as $p): ?>
            <option value="<?= htmlspecialchars($p) ?>" <?= $p === $row['posisi'] ? 'selected' : '' ?>><?= htmlspecialchars($p) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label>Alamat</label>
        <input type="text" name="alamat" value="<?= htmlspecialchars($row['alamat']) ?>">
      </div>
      <div class="field">
        <label>Gaji (Rp)</label>
        <input type="text" name="gaji" value="<?= htmlspecialchars($row['gaji']) ?>">
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-gold">Perbarui Data</button>
      <a href="index.php" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
