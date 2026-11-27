<?php
session_start();
require_once __DIR__ . '/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($koneksi, $_POST['username'] ?? '');
    $password = clean($koneksi, $_POST['password'] ?? '');

    $sql = "SELECT a.id_staff, a.username, a.password, s.nama, s.posisi
            FROM tb_admin a
            JOIN tb_staff s ON s.id_staff = a.id_staff
            WHERE a.username = '$username' LIMIT 1";
    $res = mysqli_query($koneksi, $sql);

    if ($res && mysqli_num_rows($res) === 1) {
        $row = mysqli_fetch_assoc($res);
        // NOTE: password disimpan plain di database contoh ini.
        // Untuk produksi, gunakan password_hash()/password_verify().
        if ($password === $row['password']) {
            $_SESSION['id_staff'] = $row['id_staff'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama']     = $row['nama'];
            $_SESSION['posisi']   = $row['posisi'];
            header('Location: index.php');
            exit;
        }
    }
    $error = 'Username atau password yang Anda masukkan salah.';
}

// Filter merek (opsional, dari query string) untuk katalog di sisi kiri
$filterMerek = isset($_GET['merek']) ? clean($koneksi, $_GET['merek']) : '';
$where = $filterMerek !== '' ? "WHERE k.merek = '$filterMerek'" : '';

$mobil = mysqli_query($koneksi, "
    SELECT k.*,
        (SELECT COUNT(*) FROM tb_penjualan p WHERE p.id_mobil = k.id_mobil) AS terjual
    FROM tb_kategori_mobil k
    $where
    ORDER BY k.harga DESC");

$merekList = mysqli_query($koneksi, "SELECT DISTINCT merek FROM tb_kategori_mobil ORDER BY merek ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Showroom Mobilku — Katalog &amp; Masuk Admin</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
  body.landing-body{ background:var(--cream); }

  .landing-nav{
    display:flex; align-items:center; justify-content:space-between;
    padding:18px 40px; background:linear-gradient(180deg,var(--green-950),var(--green-900));
    border-bottom:2px solid var(--gold); position:sticky; top:0; z-index:30;
  }
  .landing-nav .brandline{ display:flex; align-items:center; gap:14px; }
  .landing-nav .crest{
    width:40px;height:40px;border:1.5px solid var(--gold);border-radius:50%;
    display:flex;align-items:center;justify-content:center;color:var(--gold-light);font-size:18px;
    background:rgba(201,168,76,.08);
  }
  .landing-nav .name{ font-family:'Playfair Display',serif; color:var(--gold-light); font-size:20px; }
  .landing-nav .name small{ display:block; font-size:10px; letter-spacing:3px; color:var(--gold-dark); text-transform:uppercase; font-family:'EB Garamond',serif; }

  .landing-wrap{
    display:flex; align-items:flex-start; gap:0;
    width:100%; margin:0;
  }

  /* ---- Kiri: Katalog ---- */
  .catalog-side{ flex:1; min-width:0; padding:36px 32px 60px; }
  .catalog-side h1{ font-size:28px; color:var(--green-900); margin:0 0 6px; }
  .catalog-side .kicker{ letter-spacing:3px; text-transform:uppercase; font-size:12px; color:var(--gold-dark); margin-bottom:10px; }
  .catalog-side p.lead{ color:#6b6551; max-width:560px; margin:0 0 20px; }

  .filters{ display:flex; gap:8px; flex-wrap:wrap; margin-bottom:22px; }
  .filters a{
    padding:6px 15px; border-radius:30px; font-size:13.5px;
    border:1px solid var(--gold-dark); color:var(--green-900); background:#fffdf8;
  }
  .filters a.active, .filters a:hover{ background:var(--green-900); color:var(--gold-light); border-color:var(--gold); }

  .catalog-grid{
    display:grid; grid-template-columns:repeat(auto-fill,minmax(230px,1fr)); gap:18px;
  }
  .car-card{
    background:#fffdf8; border:1px solid var(--line); border-radius:8px;
    overflow:hidden; box-shadow:0 12px 28px -18px rgba(20,38,28,0.4);
    display:flex; flex-direction:column;
  }
  .car-photo{
    height:130px; background:linear-gradient(160deg,var(--green-900),var(--green-800));
    display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden;
  }
  .car-photo img{ width:100%; height:100%; object-fit:cover; }
  .car-photo .noimg{ color:var(--gold-light); font-size:11.5px; letter-spacing:1.5px; text-transform:uppercase; }
  .car-photo .ribbon{
    position:absolute; top:10px; right:-30px; transform:rotate(40deg);
    background:var(--danger); color:#fff; font-size:10px; letter-spacing:1px;
    padding:3px 36px; text-transform:uppercase; font-weight:600;
  }
  .car-body{ padding:14px 16px 16px; display:flex; flex-direction:column; gap:6px; flex:1; }
  .car-merek{ font-family:'Playfair Display',serif; font-size:17px; color:var(--green-900); }
  .car-type{ font-size:12.5px; color:#8a8168; text-transform:capitalize; margin-top:-4px; }
  .car-meta{ display:flex; gap:6px; flex-wrap:wrap; margin:4px 0; }
  .car-meta span{
    font-size:11px; padding:2px 8px; border-radius:20px;
    background:var(--cream-dark); color:var(--green-900); border:1px solid var(--line);
    text-transform:capitalize;
  }
  .car-price{
    margin-top:auto; padding-top:8px; border-top:1px dashed var(--line);
    font-family:'Playfair Display',serif; font-size:17px; color:var(--gold-dark);
  }

  /* ---- Kanan: Login (sticky) ---- */
  .login-side{
    width:380px; flex-shrink:0;
    min-height:calc(100vh - 78px);
    background:linear-gradient(160deg,var(--green-900),var(--green-800));
    border-right:1px solid var(--gold-dark);
    padding:52px 36px;
    position:sticky; top:78px; align-self:flex-start;
  }
  .login-side .crest{
    width:60px; height:60px; margin:0 auto 14px;
    border:1.5px solid var(--gold); border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:26px; color:var(--gold-light);
  }
  .login-side h2{ text-align:center; font-size:22px; color:var(--gold-light); margin:0 0 4px; }
  .login-side p.sub{ text-align:center; font-size:12.5px; letter-spacing:.5px; text-transform:none; color:rgba(246,241,230,.65); margin-bottom:24px; line-height:1.6; padding:0 4px; }
  .login-side p.sub b{ color:var(--gold-dark); font-weight:600; }
  .login-side .field label{ color:var(--gold-dark); }
  .login-side .field input{ background:rgba(246,241,230,0.06); border-color:rgba(201,168,76,.4); color:var(--cream); }
  .login-side .field input:focus{ border-color:var(--gold); }
  .login-side .btn-gold{ width:100%; justify-content:center; margin-top:6px; }
  .login-hint{ margin-top:16px; font-size:12px; color:rgba(246,241,230,.55); text-align:center; }

  @media (max-width: 980px){
    .landing-wrap{ flex-direction:column; }
    .login-side{ width:100%; position:static; min-height:auto; }
  }
</style>
</head>
<body class="landing-body">

<div class="landing-nav">
  <div class="brandline">
    <div class="crest">&#9813;</div>
    <div class="name">Showroom Mobilku<small>Prestige Motors</small></div>
  </div>
</div>

<div class="landing-wrap">

  <!-- ============ LOGIN ADMIN (KIRI) ============ -->
  <div class="login-side">
    <div class="crest">&#9813;</div>
    <h2>Masuk Admin</h2>
    <p class="sub">Halaman ini <b>khusus untuk Staff &amp; Admin</b> guna mengelola rincian data penjualan, daftar customer, data kategori mobil, data staff, dan data admin. (fungsi tambah, hapus, edit, simpan)</p>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="field" style="margin-bottom:18px;">
        <label>Username</label>
        <input type="text" name="username" required autofocus>
      </div>
      <div class="field" style="margin-bottom:6px;">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-gold">Masuk</button>
    </form>
    <div class="login-hint">Contoh akun: <b>kaulasonika</b> / <b>admin2</b></div>
  </div>

  <!-- ============ KATALOG (KANAN) ============ -->
  <div class="catalog-side">
    <div class="kicker">Koleksi Pilihan</div>
    <h1>Katalog Kendaraan Kami</h1>
    <p class="lead">Setiap unit dipilih dan dirawat dengan standar tertinggi — persembahan untuk Anda yang menghargai keanggunan dan ketahanan sejati.</p>

    <div class="filters">
      <a href="login.php" class="<?= $filterMerek === '' ? 'active' : '' ?>">Semua Merek</a>
      <?php while ($m = mysqli_fetch_assoc($merekList)): ?>
        <a href="login.php?merek=<?= urlencode($m['merek']) ?>" class="<?= $filterMerek === $m['merek'] ? 'active' : '' ?>">
          <?= htmlspecialchars(ucwords($m['merek'])) ?>
        </a>
      <?php endwhile; ?>
    </div>

    <div class="catalog-grid">
      <?php if (mysqli_num_rows($mobil) === 0): ?>
        <p class="empty" style="grid-column:1/-1;">Tidak ada unit yang cocok dengan filter ini.</p>
      <?php else: while ($row = mysqli_fetch_assoc($mobil)): ?>
        <div class="car-card">
          <div class="car-photo">
            <?php if ($row['foto']): ?>
              <img src="assets/img/<?= htmlspecialchars($row['foto']) ?>" alt="<?= htmlspecialchars($row['merek']) ?>"
                   onerror="this.parentElement.innerHTML='<span class=\'noimg\'>Foto Belum Tersedia</span>'">
            <?php else: ?>
              <span class="noimg">Foto Belum Tersedia</span>
            <?php endif; ?>
            <?php if ($row['terjual'] > 0): ?>
              <div class="ribbon">Terjual</div>
            <?php endif; ?>
          </div>
          <div class="car-body">
            <div class="car-merek"><?= htmlspecialchars(ucwords($row['merek'])) ?></div>
            <div class="car-type"><?= htmlspecialchars(str_replace('_',' ',$row['type'])) ?></div>
            <div class="car-meta">
              <span><?= htmlspecialchars($row['tahun']) ?></span>
              <span><?= htmlspecialchars(ucwords($row['warna'])) ?></span>
              <span><?= htmlspecialchars(strtoupper($row['no_plat'])) ?></span>
            </div>
            <div class="car-price"><?= rupiah($row['harga']) ?></div>
          </div>
        </div>
      <?php endwhile; endif; ?>
    </div>
  </div>

</div>

</body>
</html>
