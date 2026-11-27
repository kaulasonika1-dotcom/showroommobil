<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'penjualan';
$PAGE_TITLE = 'Edit Penjualan';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

$row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_penjualan WHERE id_penjualan = $id"));
if (!$row) {
    header('Location: index.php?msg=' . urlencode('Transaksi tidak ditemukan.'));
    exit;
}

$mobilList = mysqli_query($koneksi, "SELECT id_mobil, merek, type, harga FROM tb_kategori_mobil ORDER BY merek ASC");
$customerList = mysqli_query($koneksi, "SELECT id_customer, nama_customer FROM tb_customer ORDER BY nama_customer ASC");
$staffList = mysqli_query($koneksi, "SELECT id_staff, nama FROM tb_staff ORDER BY nama ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_baru     = (int) $_POST['id_penjualan'];
    $id_mobil    = (int) $_POST['id_mobil'];
    $id_customer = (int) $_POST['id_customer'];
    $id_staff    = (int) $_POST['id_staff'];
    $tanggal     = clean($koneksi, $_POST['tgl_pembelian']);
    $metode      = clean($koneksi, $_POST['metode_pembayaran']);

    if ($id_baru && $id_mobil && $id_customer && $id_staff && $tanggal !== '') {
        $sql = "UPDATE tb_penjualan SET
                    id_penjualan=$id_baru, id_mobil=$id_mobil, id_customer=$id_customer, id_staff=$id_staff,
                    tgl_pembelian='$tanggal', metode_pembayaran='$metode'
                WHERE id_penjualan = $id";
        if (mysqli_query($koneksi, $sql)) {
            header('Location: index.php?msg=' . urlencode('Transaksi berhasil diperbarui.'));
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
    <div class="breadcrumb">Penjualan</div>
    <h1>Edit Transaksi #<?= $row['id_penjualan'] ?></h1>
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
        <label>ID Penjualan</label>
        <input type="number" name="id_penjualan" value="<?= htmlspecialchars($row['id_penjualan']) ?>" required>
      </div>
      <div class="field">
        <label>Mobil</label>
        <select name="id_mobil" required>
          <?php while ($m = mysqli_fetch_assoc($mobilList)): ?>
            <option value="<?= $m['id_mobil'] ?>" <?= $m['id_mobil']==$row['id_mobil']?'selected':'' ?>>
              <?= htmlspecialchars(ucwords($m['merek'])) ?> (<?= htmlspecialchars($m['type']) ?>) — <?= rupiah($m['harga']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="field">
        <label>Customer</label>
        <select name="id_customer" required>
          <?php while ($c = mysqli_fetch_assoc($customerList)): ?>
            <option value="<?= $c['id_customer'] ?>" <?= $c['id_customer']==$row['id_customer']?'selected':'' ?>>
              <?= htmlspecialchars(ucwords(str_replace('_',' ',$c['nama_customer']))) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="field">
        <label>Staff / Sales</label>
        <select name="id_staff" required>
          <?php while ($s = mysqli_fetch_assoc($staffList)): ?>
            <option value="<?= $s['id_staff'] ?>" <?= $s['id_staff']==$row['id_staff']?'selected':'' ?>>
              <?= htmlspecialchars(ucwords($s['nama'])) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="field">
        <label>Tanggal Pembelian</label>
        <input type="date" name="tgl_pembelian" value="<?= htmlspecialchars($row['tgl_pembelian']) ?>" required>
      </div>
      <div class="field">
        <label>Metode Pembayaran</label>
        <select name="metode_pembayaran">
          <?php foreach (['cash','kredit','transfer'] as $m): ?>
            <option value="<?= $m ?>" <?= $m===$row['metode_pembayaran']?'selected':'' ?>><?= $m ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-gold">Perbarui Transaksi</button>
      <a href="index.php" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
