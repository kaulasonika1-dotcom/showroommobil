<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'penjualan';
$PAGE_TITLE = 'Tambah Penjualan';

$error = '';

$mobilList = mysqli_query($koneksi, "SELECT id_mobil, merek, type, harga FROM tb_kategori_mobil ORDER BY merek ASC");
$customerList = mysqli_query($koneksi, "SELECT id_customer, nama_customer FROM tb_customer ORDER BY nama_customer ASC");
$staffList = mysqli_query($koneksi, "SELECT id_staff, nama FROM tb_staff ORDER BY nama ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_mobil    = (int) $_POST['id_mobil'];
    $id_customer = (int) $_POST['id_customer'];
    $id_staff    = (int) $_POST['id_staff'];
    $tanggal     = clean($koneksi, $_POST['tgl_pembelian']);
    $metode      = clean($koneksi, $_POST['metode_pembayaran']);

    if ($id_mobil && $id_customer && $id_staff && $tanggal !== '') {
        $sql = "INSERT INTO tb_penjualan (id_mobil, id_customer, id_staff, tgl_pembelian, metode_pembayaran)
                VALUES ($id_mobil, $id_customer, $id_staff, '$tanggal', '$metode')";
        if (mysqli_query($koneksi, $sql)) {
            header('Location: index.php?msg=' . urlencode('Transaksi berhasil ditambahkan.'));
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
    <div class="breadcrumb">Penjualan</div>
    <h1>Tambah Transaksi</h1>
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
        <label>Mobil</label>
        <select name="id_mobil" required>
          <option value="">— Pilih Mobil —</option>
          <?php while ($m = mysqli_fetch_assoc($mobilList)): ?>
            <option value="<?= $m['id_mobil'] ?>"><?= htmlspecialchars(ucwords($m['merek'])) ?> (<?= htmlspecialchars($m['type']) ?>) — <?= rupiah($m['harga']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="field">
        <label>Customer</label>
        <select name="id_customer" required>
          <option value="">— Pilih Customer —</option>
          <?php while ($c = mysqli_fetch_assoc($customerList)): ?>
            <option value="<?= $c['id_customer'] ?>"><?= htmlspecialchars(ucwords(str_replace('_',' ',$c['nama_customer']))) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="field">
        <label>Staff / Sales</label>
        <select name="id_staff" required>
          <option value="">— Pilih Staff —</option>
          <?php while ($s = mysqli_fetch_assoc($staffList)): ?>
            <option value="<?= $s['id_staff'] ?>"><?= htmlspecialchars(ucwords($s['nama'])) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="field">
        <label>Tanggal Pembelian</label>
        <input type="date" name="tgl_pembelian" required>
      </div>
      <div class="field">
        <label>Metode Pembayaran</label>
        <select name="metode_pembayaran">
          <option value="cash">cash</option>
          <option value="kredit">kredit</option>
          <option value="transfer">transfer</option>
        </select>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-gold">Simpan Transaksi</button>
      <a href="index.php" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
