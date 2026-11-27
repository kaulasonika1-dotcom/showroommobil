<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'admin';
$PAGE_TITLE = 'Akun Admin';

$data = mysqli_query($koneksi, "
    SELECT a.id_staff, a.username, a.password, s.nama, s.posisi
    FROM tb_admin a JOIN tb_staff s ON s.id_staff = a.id_staff
    ORDER BY a.id_staff ASC");

require_once __DIR__ . '/../includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Keamanan</div>
    <h1>Akun Admin</h1>
  </div>
  <a href="add.php" class="btn btn-gold">+ Tambah Akun</a>
</div>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<div class="card">
  <div class="table-wrap">
    <table class="lux">
      <thead>
        <tr><th>ID Staff</th><th>Nama</th><th>Username</th><th>Password</th><th>Posisi</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($data) === 0): ?>
          <tr><td colspan="6" class="empty">Belum ada akun admin.</td></tr>
        <?php else: while ($row = mysqli_fetch_assoc($data)): ?>
          <tr>
            <td>#<?= $row['id_staff'] ?></td>
            <td><b><?= htmlspecialchars(ucwords($row['nama'])) ?></b></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td>&bull;&bull;&bull;&bull;&bull;&bull;</td>
            <td><span class="badge"><?= htmlspecialchars(str_replace('_',' ',$row['posisi'])) ?></span></td>
            <td>
              <div class="actions">
                <a class="btn btn-outline btn-sm" href="edit.php?id=<?= $row['id_staff'] ?>">Edit</a>
                <a class="btn btn-danger btn-sm" href="delete.php?id=<?= $row['id_staff'] ?>" onclick="return confirm('Hapus akun admin ini?');">Hapus</a>
              </div>
            </td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
