<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'mobil';
$PAGE_TITLE = 'Edit Mobil';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

$row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_kategori_mobil WHERE id_mobil = $id"));
if (!$row) {
    header('Location: index.php?msg=' . urlencode('Data mobil tidak ditemukan.'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_baru  = clean($koneksi, $_POST['id_mobil']);
    $merek    = clean($koneksi, $_POST['merek']);
    $type     = clean($koneksi, $_POST['type']);
    $tahun    = (int) $_POST['tahun'];
    $warna    = clean($koneksi, $_POST['warna']);
    $no_plat  = clean($koneksi, $_POST['no_plat']);
    $harga    = (float) str_replace(['.', ','], '', $_POST['harga']);
    $kilometer   = (int) str_replace(['.', ','], '', $_POST['kilometer']);
    $transmisi   = clean($koneksi, $_POST['transmisi']);
    $bahan_bakar = clean($koneksi, $_POST['bahan_bakar']);
    $deskripsi   = clean($koneksi, $_POST['deskripsi']);
    $foto     = $row['foto'];

    if (!empty($_FILES['foto']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (in_array($ext, $allowed)) {
            $foto = $id_baru . '_' . time() . '.' . $ext;
            $target = __DIR__ . '/../assets/img/' . $foto;
            @move_uploaded_file($_FILES['foto']['tmp_name'], $target);
        }
    }

    if ($id_baru === '') {
        $error = 'ID Mobil tidak boleh kosong.';
    } else {
        $sql = "UPDATE tb_kategori_mobil SET
                    id_mobil='$id_baru', merek='$merek', type='$type', tahun=$tahun, warna='$warna',
                    no_plat='$no_plat', harga=$harga, foto='" . mysqli_real_escape_string($koneksi,$foto) . "',
                    kilometer=$kilometer, transmisi='$transmisi', bahan_bakar='$bahan_bakar', deskripsi='$deskripsi'
                WHERE id_mobil = $id";

        if (mysqli_query($koneksi, $sql)) {
            header('Location: index.php?msg=' . urlencode('Data mobil berhasil diperbarui.'));
            exit;
        } else {
            $error = 'Gagal memperbarui data: ' . mysqli_error($koneksi);
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Kategori Mobil</div>
    <h1>Edit Data Mobil</h1>
  </div>
  <a href="index.php" class="btn btn-outline">&larr; Kembali</a>
</div>

<?php if ($error): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
  <form method="POST" enctype="multipart/form-data">
    <div class="form-grid">
      <div class="field">
        <label>ID Mobil</label>
        <input type="text" name="id_mobil" value="<?= htmlspecialchars($row['id_mobil']) ?>" required>
      </div>
      <div class="field">
        <label>Merek</label>
        <input type="text" name="merek" value="<?= htmlspecialchars($row['merek']) ?>" required>
      </div>
      <div class="field">
        <label>Tipe</label>
        <input type="text" name="type" value="<?= htmlspecialchars($row['type']) ?>">
      </div>
      <div class="field">
        <label>Tahun</label>
        <input type="number" name="tahun" value="<?= htmlspecialchars($row['tahun']) ?>">
      </div>
      <div class="field">
        <label>Warna</label>
        <input type="text" name="warna" value="<?= htmlspecialchars($row['warna']) ?>">
      </div>
      <div class="field">
        <label>No. Plat</label>
        <input type="text" name="no_plat" value="<?= htmlspecialchars($row['no_plat']) ?>">
      </div>
      <div class="field">
        <label>Harga (Rp)</label>
        <input type="text" name="harga" value="<?= htmlspecialchars($row['harga']) ?>">
      </div>
      <div class="field">
        <label>Kilometer</label>
        <input type="text" name="kilometer" value="<?= htmlspecialchars($row['kilometer']) ?>">
      </div>
      <div class="field">
        <label>Transmisi</label>
        <select name="transmisi">
          <option value="">— Pilih —</option>
          <option value="manual" <?= $row['transmisi']==='manual'?'selected':'' ?>>Manual</option>
          <option value="matic" <?= $row['transmisi']==='matic'?'selected':'' ?>>Matic</option>
        </select>
      </div>
      <div class="field">
        <label>Bahan Bakar</label>
        <select name="bahan_bakar">
          <option value="">— Pilih —</option>
          <option value="bensin" <?= $row['bahan_bakar']==='bensin'?'selected':'' ?>>Bensin</option>
          <option value="solar" <?= $row['bahan_bakar']==='solar'?'selected':'' ?>>Solar</option>
          <option value="hybrid" <?= $row['bahan_bakar']==='hybrid'?'selected':'' ?>>Hybrid</option>
          <option value="listrik" <?= $row['bahan_bakar']==='listrik'?'selected':'' ?>>Listrik</option>
        </select>
      </div>
      <div class="field" style="grid-column:1/-1;">
        <label>Deskripsi Singkat</label>
        <textarea name="deskripsi" rows="3"><?= htmlspecialchars($row['deskripsi']) ?></textarea>
      </div>
      <div class="field">
        <label>Foto Mobil (kosongkan jika tidak ganti)</label>
        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-gold">Perbarui Data</button>
      <a href="index.php" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
