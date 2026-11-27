<?php
$BASE = '../';
require_once __DIR__ . '/../includes/auth.php';
$ACTIVE = 'mobil';
$PAGE_TITLE = 'Tambah Mobil';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_mobil = clean($koneksi, $_POST['id_mobil']);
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
    $foto     = '';

    if (!empty($_FILES['foto']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (in_array($ext, $allowed)) {
            $foto = $id_mobil . '_' . time() . '.' . $ext;
            $target = __DIR__ . '/../assets/img/' . $foto;
            @move_uploaded_file($_FILES['foto']['tmp_name'], $target);
        } else {
            $error = 'Format foto harus jpg, jpeg, png, atau webp.';
        }
    }

    if (!$error && $id_mobil !== '' && $merek !== '') {
        $sql = "INSERT INTO tb_kategori_mobil (id_mobil, merek, type, tahun, warna, no_plat, harga, foto, kilometer, transmisi, bahan_bakar, deskripsi)
                VALUES ('$id_mobil','$merek','$type',$tahun,'$warna','$no_plat',$harga,'" . mysqli_real_escape_string($koneksi,$foto) . "',$kilometer,'$transmisi','$bahan_bakar','$deskripsi')";
        if (mysqli_query($koneksi, $sql)) {
            header('Location: index.php?msg=' . urlencode('Data mobil berhasil ditambahkan.'));
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
        }
    } elseif (!$error) {
        $error = 'ID Mobil dan Merek wajib diisi.';
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="topbar">
  <div>
    <div class="breadcrumb">Kategori Mobil</div>
    <h1>Tambah Mobil Baru</h1>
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
        <input type="text" name="id_mobil" placeholder="cth: 10112026" required>
      </div>
      <div class="field">
        <label>Merek</label>
        <input type="text" name="merek" placeholder="cth: toyota" required>
      </div>
      <div class="field">
        <label>Tipe</label>
        <input type="text" name="type" placeholder="cth: g_manual">
      </div>
      <div class="field">
        <label>Tahun</label>
        <input type="number" name="tahun" min="1980" max="2100" placeholder="2026">
      </div>
      <div class="field">
        <label>Warna</label>
        <input type="text" name="warna" placeholder="cth: putih">
      </div>
      <div class="field">
        <label>No. Plat</label>
        <input type="text" name="no_plat" placeholder="cth: b_1234_ab">
      </div>
      <div class="field">
        <label>Harga (Rp)</label>
        <input type="text" name="harga" placeholder="cth: 500000000">
      </div>
      <div class="field">
        <label>Kilometer</label>
        <input type="text" name="kilometer" placeholder="cth: 25000">
      </div>
      <div class="field">
        <label>Transmisi</label>
        <select name="transmisi">
          <option value="">— Pilih —</option>
          <option value="manual">Manual</option>
          <option value="matic">Matic</option>
        </select>
      </div>
      <div class="field">
        <label>Bahan Bakar</label>
        <select name="bahan_bakar">
          <option value="">— Pilih —</option>
          <option value="bensin">Bensin</option>
          <option value="solar">Solar</option>
          <option value="hybrid">Hybrid</option>
          <option value="listrik">Listrik</option>
        </select>
      </div>
      <div class="field" style="grid-column:1/-1;">
        <label>Deskripsi Singkat</label>
        <textarea name="deskripsi" rows="3" placeholder="cth: Mobil terawat, servis rutin, siap pakai."></textarea>
      </div>
      <div class="field">
        <label>Foto Mobil</label>
        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-gold">Simpan Data</button>
      <a href="index.php" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
