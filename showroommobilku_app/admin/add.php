<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'admin';
$PAGE_TITLE = 'Tambah Akun Admin';

$error = '';

// Hanya staff yang belum punya akun admin
$staffOptions = mysqli_query($koneksi, "
    SELECT s.id_staff, s.nama FROM tb_staff s
    WHERE s.id_staff NOT IN (SELECT id_staff FROM tb_admin)
    ORDER BY s.nama ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_staff = (int) $_POST['id_staff'];
    $username = clean($koneksi, $_POST['username']);
    $password = clean($koneksi, $_POST['password']);

    if ($id_staff > 0 && $username !== '' && $password !== '') {
        $sql = "INSERT INTO tb_admin (id_staff, username, password) VALUES ($id_staff,'$username','$password')";
        if (mysqli_query($koneksi, $sql)) {
            header('Location: index.php?msg=' . urlencode('Akun admin berhasil ditambahkan.'));
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
        }
    } else {
        $error = 'Semua field wajib diisi.';
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Akun Admin</div>
    <h1>Tambah Akun Admin</h1>
  </div>
  <a href="index.php" class="btn btn-outline">&larr; Kembali</a>
</div>

<?php if ($error): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
  <form method="POST">
    <div class="form-grid single">
      <div class="field">
        <label>Pilih Staff</label>
        <select name="id_staff" required>
          <option value="">— Pilih Staff —</option>
          <?php while ($s = mysqli_fetch_assoc($staffOptions)): ?>
            <option value="<?= $s['id_staff'] ?>">#<?= $s['id_staff'] ?> — <?= htmlspecialchars(ucwords($s['nama'])) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="field">
        <label>Username</label>
        <input type="text" name="username" placeholder="cth: reza_admin" required>
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-gold">Simpan Akun</button>
      <a href="index.php" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
