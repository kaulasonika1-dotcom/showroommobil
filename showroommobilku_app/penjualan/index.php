<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'penjualan';
$PAGE_TITLE = 'Penjualan';

$data = mysqli_query($koneksi, "
    SELECT p.*, k.merek, k.type, k.harga, c.nama_customer, s.nama AS nama_staff
    FROM tb_penjualan p
    JOIN tb_kategori_mobil k ON k.id_mobil = p.id_mobil
    JOIN tb_customer c ON c.id_customer = p.id_customer
    JOIN tb_staff s ON s.id_staff = p.id_staff
    ORDER BY p.tgl_pembelian DESC, p.id_penjualan DESC");

require_once __DIR__ . '/../includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Transaksi</div>
    <h1>Data Penjualan</h1>
  </div>
  <a href="add.php" class="btn btn-gold">+ Tambah Transaksi</a>
</div>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<div class="card">
  <div class="table-wrap">
    <table class="lux">
      <thead>
        <tr><th>ID</th><th>Mobil</th><th>Customer</th><th>Sales</th><th>Tanggal</th><th>Pembayaran</th><th>Harga</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($data) === 0): ?>
          <tr><td colspan="8" class="empty">Belum ada transaksi penjualan.</td></tr>
        <?php else: while ($row = mysqli_fetch_assoc($data)): ?>
          <tr>
            <td>#<?= $row['id_penjualan'] ?></td>
            <td><?= htmlspecialchars(ucwords($row['merek'])) ?> <span style="color:#8a8168">(<?= htmlspecialchars($row['type']) ?>)</span></td>
            <td><?= htmlspecialchars(ucwords(str_replace('_',' ',$row['nama_customer']))) ?></td>
            <td><?= htmlspecialchars(ucwords($row['nama_staff'])) ?></td>
            <td><?= date('d M Y', strtotime($row['tgl_pembelian'])) ?></td>
            <td><span class="badge"><?= htmlspecialchars($row['metode_pembayaran']) ?></span></td>
            <td><?= rupiah($row['harga']) ?></td>
            <td>
              <div class="actions">
                <a class="btn btn-outline btn-sm" href="edit.php?id=<?= $row['id_penjualan'] ?>">Edit</a>
                <a class="btn btn-danger btn-sm" href="delete.php?id=<?= $row['id_penjualan'] ?>" onclick="return confirm('Hapus transaksi ini?');">Hapus</a>
              </div>
            </td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
