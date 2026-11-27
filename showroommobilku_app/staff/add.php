<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'staff';
$PAGE_TITLE = 'Tambah Staff';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_staff = (int) $_POST['id_staff'];
    $nama     = clean($koneksi, $_POST['nama']);
    $telp     = clean($koneksi, $_POST['no_telp']);
    $posisi   = clean($koneksi, $_POST['posisi']);
    $alamat   = clean($koneksi, $_POST['alamat']);
    $gaji     = (float) str_replace(['.', ','], '', $_POST['gaji']);

    if ($id_staff > 0 && $nama !== '') {
        $sql = "INSERT INTO tb_staff (id_staff, nama, no_telp, posisi, alamat, gaji)
                VALUES ($id_staff,'$nama','$telp','$posisi','$alamat',$gaji)";
        if (mysqli_query($koneksi, $sql)) {
            header('Location: index.php?msg=' . urlencode('Staff berhasil ditambahkan.'));
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
        }
    } else {
        $error = 'ID Staff dan Nama wajib diisi.';
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Staff</div>
    <h1>Tambah Staff</h1>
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
        <input type="number" name="id_staff" placeholder="cth: 107" required>
      </div>
      <div class="field">
        <label>Nama</label>
        <input type="text" name="nama" placeholder="cth: reza" required>
      </div>
      <div class="field">
        <label>No. Telepon</label>
        <input type="text" name="no_telp" placeholder="cth: 081234567890">
      </div>
      <div class="field">
        <label>Posisi</label>
        <select name="posisi">
          <option value="admin1">admin1</option>
          <option value="admin2">admin2</option>
          <option value="driver">driver</option>
          <option value="leasing">leasing</option>
          <option value="sales_penjualan">sales_penjualan</option>
          <option value="sales_penjualan2">sales_penjualan2</option>
        </select>
      </div>
      <div class="field">
        <label>Alamat</label>
        <input type="text" name="alamat" placeholder="cth: jakarta">
      </div>
      <div class="field">
        <label>Gaji (Rp)</label>
        <input type="text" name="gaji" placeholder="cth: 6000000">
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-gold">Simpan Data</button>
      <a href="index.php" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
