<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'mobil';
$PAGE_TITLE = 'Kategori Mobil';

$data = mysqli_query($koneksi, "SELECT * FROM tb_kategori_mobil ORDER BY id_mobil DESC");

require_once __DIR__ . '/../includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Inventaris</div>
    <h1>Kategori Mobil</h1>
  </div>
  <a href="add.php" class="btn btn-gold">+ Tambah Mobil</a>
</div>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<div class="card">
  <div class="table-wrap">
    <table class="lux">
      <thead>
        <tr>
          <th>ID</th><th>Foto</th><th>Merek</th><th>Tipe</th><th>Tahun</th><th>Warna</th><th>No. Plat</th><th>KM</th><th>Transmisi</th><th>Bahan Bakar</th><th>Harga</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($data) === 0): ?>
          <tr><td colspan="12" class="empty">Belum ada data mobil.</td></tr>
        <?php else: while ($row = mysqli_fetch_assoc($data)): ?>
          <tr>
            <td>#<?= htmlspecialchars($row['id_mobil']) ?></td>
            <td>
              <?php if ($row['foto']): ?>
                <img src="../assets/img/<?= htmlspecialchars($row['foto']) ?>" class="thumb" onerror="this.style.display='none'">
              <?php else: ?>
                <span style="color:#8a8168">—</span>
              <?php endif; ?>
            </td>
            <td><b><?= htmlspecialchars(ucwords($row['merek'])) ?></b></td>
            <td><?= htmlspecialchars($row['type']) ?></td>
            <td><?= htmlspecialchars($row['tahun']) ?></td>
            <td><?= htmlspecialchars(ucwords($row['warna'])) ?></td>
            <td><?= htmlspecialchars(strtoupper($row['no_plat'])) ?></td>
            <td><?= $row['kilometer'] ? htmlspecialchars(number_format($row['kilometer'],0,',','.')).' km' : '—' ?></td>
            <td><?= $row['transmisi'] ? htmlspecialchars(ucwords($row['transmisi'])) : '—' ?></td>
            <td><?= $row['bahan_bakar'] ? htmlspecialchars(ucwords($row['bahan_bakar'])) : '—' ?></td>
            <td><?= rupiah($row['harga']) ?></td>
            <td>
              <div class="actions">
                <a class="btn btn-outline btn-sm" href="edit.php?id=<?= $row['id_mobil'] ?>">Edit</a>
                <a class="btn btn-danger btn-sm" href="delete.php?id=<?= $row['id_mobil'] ?>" onclick="return confirm('Hapus data mobil ini?');">Hapus</a>
              </div>
            </td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
