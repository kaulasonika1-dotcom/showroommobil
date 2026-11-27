<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'staff';
$PAGE_TITLE = 'Staff';

$data = mysqli_query($koneksi, "SELECT * FROM tb_staff ORDER BY id_staff ASC");

require_once __DIR__ . '/../includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Manajemen</div>
    <h1>Data Staff</h1>
  </div>
  <a href="add.php" class="btn btn-gold">+ Tambah Staff</a>
</div>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<div class="card">
  <div class="table-wrap">
    <table class="lux">
      <thead>
        <tr><th>ID</th><th>Nama</th><th>No. Telepon</th><th>Posisi</th><th>Alamat</th><th>Gaji</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($data) === 0): ?>
          <tr><td colspan="7" class="empty">Belum ada data staff.</td></tr>
        <?php else: while ($row = mysqli_fetch_assoc($data)): ?>
          <tr>
            <td>#<?= $row['id_staff'] ?></td>
            <td><b><?= htmlspecialchars(ucwords($row['nama'])) ?></b></td>
            <td><?= htmlspecialchars($row['no_telp']) ?></td>
            <td><span class="badge"><?= htmlspecialchars(str_replace('_',' ',$row['posisi'])) ?></span></td>
            <td><?= htmlspecialchars(ucwords($row['alamat'])) ?></td>
            <td><?= rupiah($row['gaji']) ?></td>
            <td>
              <div class="actions">
                <a class="btn btn-outline btn-sm" href="edit.php?id=<?= $row['id_staff'] ?>">Edit</a>
                <a class="btn btn-danger btn-sm" href="delete.php?id=<?= $row['id_staff'] ?>" onclick="return confirm('Hapus staff ini?');">Hapus</a>
              </div>
            </td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
