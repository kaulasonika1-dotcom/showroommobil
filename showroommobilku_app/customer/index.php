<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'customer';
$PAGE_TITLE = 'Customer';

$data = mysqli_query($koneksi, "SELECT * FROM tb_customer ORDER BY id_customer DESC");

require_once __DIR__ . '/../includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Manajemen</div>
    <h1>Data Customer</h1>
  </div>
  <a href="add.php" class="btn btn-gold">+ Tambah Customer</a>
</div>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<div class="card">
  <div class="table-wrap">
    <table class="lux">
      <thead>
        <tr><th>ID</th><th>Nama</th><th>No. Telepon</th><th>Alamat</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($data) === 0): ?>
          <tr><td colspan="5" class="empty">Belum ada data customer.</td></tr>
        <?php else: while ($row = mysqli_fetch_assoc($data)): ?>
          <tr>
            <td>#<?= $row['id_customer'] ?></td>
            <td><b><?= htmlspecialchars(ucwords(str_replace('_',' ',$row['nama_customer']))) ?></b></td>
            <td><?= htmlspecialchars($row['no_telp']) ?></td>
            <td><?= htmlspecialchars(ucwords($row['alamat_customer'])) ?></td>
            <td>
              <div class="actions">
                <a class="btn btn-outline btn-sm" href="edit.php?id=<?= $row['id_customer'] ?>">Edit</a>
                <a class="btn btn-danger btn-sm" href="delete.php?id=<?= $row['id_customer'] ?>" onclick="return confirm('Hapus customer ini?');">Hapus</a>
              </div>
            </td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
