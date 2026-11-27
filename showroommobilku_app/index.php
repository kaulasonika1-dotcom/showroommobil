<?php
$BASE = '';
require_once __DIR__ . '/includes/auth.php';

$ACTIVE = 'dashboard';
$PAGE_TITLE = 'Dashboard';

$totalMobil = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) c FROM tb_kategori_mobil"))['c'];
$totalPenjualan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) c FROM tb_penjualan"))['c'];
$totalCustomer = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) c FROM tb_customer"))['c'];
$totalStaff = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) c FROM tb_staff"))['c'];
$totalOmzet = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT COALESCE(SUM(k.harga),0) total
    FROM tb_penjualan p JOIN tb_kategori_mobil k ON k.id_mobil = p.id_mobil"))['total'];

$recent = mysqli_query($koneksi, "
    SELECT p.id_penjualan, k.merek, k.type, c.nama_customer, s.nama AS nama_staff,
           p.tgl_pembelian, p.metode_pembayaran, k.harga
    FROM tb_penjualan p
    JOIN tb_kategori_mobil k ON k.id_mobil = p.id_mobil
    JOIN tb_customer c ON c.id_customer = p.id_customer
    JOIN tb_staff s ON s.id_staff = p.id_staff
    ORDER BY p.tgl_pembelian DESC LIMIT 5");

require_once __DIR__ . '/includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Selamat Datang, <?= htmlspecialchars($_SESSION['nama']) ?></div>
    <h1>Ikhtisar Showroom</h1>
  </div>
</div>

<div class="stats">
  <div class="stat">
    <div class="num"><?= $totalMobil ?></div>
    <div class="label">Unit Mobil</div>
  </div>
  <div class="stat">
    <div class="num"><?= $totalPenjualan ?></div>
    <div class="label">Transaksi Penjualan</div>
  </div>
  <div class="stat">
    <div class="num"><?= $totalCustomer ?></div>
    <div class="label">Pelanggan</div>
  </div>
  <div class="stat">
    <div class="num"><?= $totalStaff ?></div>
    <div class="label">Staff Aktif</div>
  </div>
  <div class="stat">
    <div class="num" style="font-size:22px;"><?= rupiah($totalOmzet) ?></div>
    <div class="label">Total Omzet</div>
  </div>
</div>

<div class="card">
  <h2>Transaksi Terbaru</h2>
  <div class="table-wrap">
    <table class="lux">
      <thead>
        <tr>
          <th>ID</th><th>Mobil</th><th>Customer</th><th>Sales</th><th>Tanggal</th><th>Pembayaran</th><th>Harga</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($recent) === 0): ?>
          <tr><td colspan="7" class="empty">Belum ada transaksi.</td></tr>
        <?php else: while ($r = mysqli_fetch_assoc($recent)): ?>
          <tr>
            <td>#<?= $r['id_penjualan'] ?></td>
            <td><?= htmlspecialchars(ucwords(str_replace('_',' ',$r['merek']))) ?> <span style="color:#8a8168">(<?= htmlspecialchars($r['type']) ?>)</span></td>
            <td><?= htmlspecialchars(ucwords(str_replace('_',' ',$r['nama_customer']))) ?></td>
            <td><?= htmlspecialchars(ucwords($r['nama_staff'])) ?></td>
            <td><?= date('d M Y', strtotime($r['tgl_pembelian'])) ?></td>
            <td><span class="badge"><?= htmlspecialchars($r['metode_pembayaran']) ?></span></td>
            <td><?= rupiah($r['harga']) ?></td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
