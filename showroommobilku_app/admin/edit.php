<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'admin';
$PAGE_TITLE = 'Edit Akun Admin';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

$row = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT a.*, s.nama FROM tb_admin a JOIN tb_staff s ON s.id_staff = a.id_staff
    WHERE a.id_staff = $id"));
if (!$row) {
    header('Location: index.php?msg=' . urlencode('Akun admin tidak ditemukan.'));
    exit;
}

// Staff yang belum punya akun admin, ditambah staff pemilik akun ini sendiri (supaya tetap terpilih)
$staffOptions = mysqli_query($koneksi, "
    SELECT id_staff, nama FROM tb_staff
    WHERE id_staff NOT IN (SELECT id_staff FROM tb_admin) OR id_staff = $id
    ORDER BY nama ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_baru  = (int) $_POST['id_staff'];
    $username = clean($koneksi, $_POST['username']);
    $password = clean($koneksi, $_POST['password']);

    if ($id_baru > 0 && $username !== '' && $password !== '') {
        $sql = "UPDATE tb_admin SET id_staff=$id_baru, username='$username', password='$password' WHERE id_staff = $id";
        if (mysqli_query($koneksi, $sql)) {
            header('Location: index.php?msg=' . urlencode('Akun admin berhasil diperbarui.'));
            exit;
        } else {
            $error = 'Gagal memperbarui data: ' . mysqli_error($koneksi);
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
    <h1>Edit Akun Admin</h1>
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
        <label>Staff (ID Terhubung)</label>
        <select name="id_staff" required>
          <?php while ($s = mysqli_fetch_assoc($staffOptions)): ?>
            <option value="<?= $s['id_staff'] ?>" <?= $s['id_staff']==$row['id_staff']?'selected':'' ?>>
              #<?= $s['id_staff'] ?> — <?= htmlspecialchars(ucwords($s['nama'])) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="field">
        <label>Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($row['username']) ?>" required>
      </div>
      <div class="field">
        <label>Password</label>
        <input type="text" name="password" value="<?= htmlspecialchars($row['password']) ?>" required>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-gold">Perbarui Akun</button>
      <a href="index.php" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
