<?php
require_once __DIR__ . '/config.php';

// Filter merek (opsional, dari query string)
$filterMerek = isset($_GET['merek']) ? clean($koneksi, $_GET['merek']) : '';

$where = '';
if ($filterMerek !== '') {
    $where = "WHERE k.merek = '$filterMerek'";
}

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
<title>Katalog — Showroom Mobilku</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
  body.catalog-body{ background:var(--cream); }

  .catalog-nav{
    display:flex; align-items:center; justify-content:space-between;
    padding:20px 48px; background:linear-gradient(180deg,var(--green-950),var(--green-900));
    border-bottom:2px solid var(--gold); position:sticky; top:0; z-index:20;
  }
  .catalog-nav .brandline{ display:flex; align-items:center; gap:14px; }
  .catalog-nav .crest{
    width:42px;height:42px;border:1.5px solid var(--gold);border-radius:50%;
    display:flex;align-items:center;justify-content:center;color:var(--gold-light);font-size:19px;
    background:rgba(201,168,76,.08);
  }
  .catalog-nav .name{ font-family:'Playfair Display',serif; color:var(--gold-light); font-size:21px; }
  .catalog-nav .name small{ display:block; font-size:10.5px; letter-spacing:3px; color:var(--gold-dark); text-transform:uppercase; font-family:'EB Garamond',serif; }

  .hero{
    text-align:center; padding:64px 24px 46px;
    background:
      radial-gradient(circle at 30% 20%, rgba(201,168,76,.10), transparent 50%),
      radial-gradient(circle at 75% 60%, rgba(201,168,76,.08), transparent 50%),
      linear-gradient(180deg,var(--green-950),var(--green-900) 70%, var(--cream));
    color:var(--cream);
  }
  .hero .kicker{ letter-spacing:4px; text-transform:uppercase; font-size:12.5px; color:var(--gold); margin-bottom:14px; }
  .hero h1{ font-size:42px; color:var(--gold-light); margin:0 0 14px; }
  .hero p{ max-width:560px; margin:0 auto; color:rgba(246,241,230,.8); font-size:18px; }

  .filters{
    display:flex; gap:10px; flex-wrap:wrap; justify-content:center;
    padding:26px 24px 6px;
  }
  .filters a{
    padding:8px 18px; border-radius:30px; font-size:14.5px;
    border:1px solid var(--gold-dark); color:var(--green-900);
    background:#fffdf8;
  }
  .filters a.active, .filters a:hover{ background:var(--green-900); color:var(--gold-light); border-color:var(--gold); }

  .catalog-grid{
    max-width:1180px; margin:0 auto; padding:28px 24px 70px;
    display:grid; grid-template-columns:repeat(auto-fill,minmax(270px,1fr)); gap:26px;
  }
  .car-card{
    background:#fffdf8; border:1px solid var(--line); border-radius:8px;
    overflow:hidden; box-shadow:0 14px 34px -20px rgba(20,38,28,0.4);
    display:flex; flex-direction:column;
    transition:transform .2s ease, box-shadow .2s ease;
  }
  .car-card:hover{ transform:translateY(-4px); box-shadow:0 20px 40px -18px rgba(20,38,28,0.5); }
  .car-photo{
    height:170px; background:linear-gradient(160deg,var(--green-900),var(--green-800));
    display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden;
  }
  .car-photo img{ width:100%; height:100%; object-fit:cover; }
  .car-photo .noimg{ color:var(--gold-light); font-size:13px; letter-spacing:2px; text-transform:uppercase; }
  .car-photo .ribbon{
    position:absolute; top:12px; right:-32px; transform:rotate(40deg);
    background:var(--danger); color:#fff; font-size:11px; letter-spacing:1px;
    padding:4px 40px; text-transform:uppercase; font-weight:600;
  }
  .car-body{ padding:18px 20px 20px; display:flex; flex-direction:column; gap:8px; flex:1; }
  .car-merek{ font-family:'Playfair Display',serif; font-size:20px; color:var(--green-900); }
  .car-type{ font-size:14px; color:#8a8168; text-transform:capitalize; margin-top:-6px; }
  .car-meta{ display:flex; gap:8px; flex-wrap:wrap; margin:6px 0; }
  .car-meta span{
    font-size:12px; padding:3px 10px; border-radius:20px;
    background:var(--cream-dark); color:var(--green-900); border:1px solid var(--line);
    text-transform:capitalize;
  }
  .car-desc{
    font-size:13px; color:#6b6350; line-height:1.5;
    display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
  }
  .car-price{
    margin-top:auto; padding-top:10px; border-top:1px dashed var(--line);
    font-family:'Playfair Display',serif; font-size:21px; color:var(--gold-dark);
  }
  .car-cta{ margin-top:10px; }
  .car-cta a{
    display:block; text-align:center; padding:9px; border-radius:4px;
    background:var(--green-900); color:var(--gold-light); font-weight:600; font-size:15px;
    border:1px solid var(--gold);
  }
  .car-cta a:hover{ background:var(--gold); color:var(--green-950); }
  .car-card{ cursor:pointer; }

  /* Modal Detail Mobil */
  .modal-overlay{
    display:none; position:fixed; inset:0; background:rgba(20,30,20,.72);
    z-index:100; padding:30px 16px; overflow-y:auto;
    align-items:flex-start; justify-content:center;
  }
  .modal-overlay.show{ display:flex; }
  .modal-box{
    background:#fffdf8; border-radius:10px; max-width:820px; width:100%;
    margin-top:20px; overflow:hidden; box-shadow:0 30px 60px -20px rgba(0,0,0,.5);
    position:relative; display:flex; flex-wrap:wrap;
  }
  .modal-close{
    position:absolute; top:12px; right:14px; z-index:5;
    background:rgba(20,38,28,.6); color:#fff; border:none; border-radius:50%;
    width:34px; height:34px; font-size:20px; line-height:1; cursor:pointer;
  }
  .modal-close:hover{ background:var(--gold); color:var(--green-950); }
  .modal-photo{
    flex:1 1 320px; min-height:260px; background:linear-gradient(160deg,var(--green-900),var(--green-800));
    display:flex; align-items:center; justify-content:center; overflow:hidden;
  }
  .modal-photo img{ width:100%; height:100%; object-fit:cover; }
  .modal-photo .noimg{ color:var(--gold-light); font-size:13px; letter-spacing:2px; text-transform:uppercase; }
  .modal-info{ flex:1 1 340px; padding:30px 32px; display:flex; flex-direction:column; gap:10px; }
  .modal-info .ribbon-sold{
    display:inline-block; background:var(--danger); color:#fff; font-size:11px; letter-spacing:1px;
    padding:4px 12px; border-radius:20px; text-transform:uppercase; font-weight:600; width:fit-content;
  }
  .modal-merek{ font-family:'Playfair Display',serif; font-size:28px; color:var(--green-900); }
  .modal-type{ font-size:15px; color:#8a8168; text-transform:capitalize; margin-top:-8px; }
  .modal-meta{ display:flex; gap:8px; flex-wrap:wrap; margin:4px 0; }
  .modal-meta span{
    font-size:13px; padding:4px 12px; border-radius:20px;
    background:var(--cream-dark); color:var(--green-900); border:1px solid var(--line);
    text-transform:capitalize;
  }
  .modal-desc{ font-size:14.5px; color:#6b6350; line-height:1.6; }
  .modal-price{
    margin-top:auto; padding-top:14px; border-top:1px dashed var(--line);
    font-family:'Playfair Display',serif; font-size:26px; color:var(--gold-dark);
  }
  .modal-cta a{
    display:block; text-align:center; padding:11px; border-radius:4px;
    background:var(--green-900); color:var(--gold-light); font-weight:600; font-size:15px;
    border:1px solid var(--gold);
  }
  .modal-cta a:hover{ background:var(--gold); color:var(--green-950); }

  .catalog-footer{
    text-align:center; padding:26px; background:var(--green-950); color:rgba(246,241,230,.6);
    font-size:13px; letter-spacing:1px;
  }
</style>
</head>
<body class="catalog-body">

<div class="catalog-nav">
  <div class="brandline">
    <div class="crest">&#9813;</div>
    <div class="name">Showroom Mobilku<small>Prestige Motors</small></div>
  </div>
  <a href="login.php" class="btn btn-gold btn-sm">Masuk Admin</a>
</div>

<div class="hero">
  <div class="kicker">Koleksi Pilihan</div>
  <h1>Katalog Kendaraan Kami</h1>
  <p>Setiap unit dipilih dan dirawat dengan standar tertinggi — persembahan untuk Anda yang menghargai keanggunan dan ketahanan sejati.</p>
</div>

<div class="filters">
  <a href="katalog.php" class="<?= $filterMerek === '' ? 'active' : '' ?>">Semua Merek</a>
  <?php while ($m = mysqli_fetch_assoc($merekList)): ?>
    <a href="katalog.php?merek=<?= urlencode($m['merek']) ?>" class="<?= $filterMerek === $m['merek'] ? 'active' : '' ?>">
      <?= htmlspecialchars(ucwords($m['merek'])) ?>
    </a>
  <?php endwhile; ?>
</div>

<div class="catalog-grid">
  <?php if (mysqli_num_rows($mobil) === 0): ?>
    <p class="empty" style="grid-column:1/-1;">Tidak ada unit yang cocok dengan filter ini.</p>
  <?php else: while ($row = mysqli_fetch_assoc($mobil)): ?>
    <div class="car-card"
      onclick="openDetail(this)"
      data-merek="<?= htmlspecialchars(ucwords($row['merek'])) ?>"
      data-type="<?= htmlspecialchars(str_replace('_',' ',$row['type'])) ?>"
      data-tahun="<?= htmlspecialchars($row['tahun']) ?>"
      data-warna="<?= htmlspecialchars(ucwords($row['warna'])) ?>"
      data-plat="<?= htmlspecialchars(strtoupper($row['no_plat'])) ?>"
      data-km="<?= !empty($row['kilometer']) ? htmlspecialchars(number_format($row['kilometer'],0,',','.')).' km' : '' ?>"
      data-transmisi="<?= htmlspecialchars(ucwords($row['transmisi'] ?? '')) ?>"
      data-bahanbakar="<?= htmlspecialchars(ucwords($row['bahan_bakar'] ?? '')) ?>"
      data-desc="<?= htmlspecialchars($row['deskripsi'] ?? '') ?>"
      data-harga="<?= htmlspecialchars(rupiah($row['harga'])) ?>"
      data-foto="<?= $row['foto'] ? 'assets/img/' . htmlspecialchars($row['foto']) : '' ?>"
      data-terjual="<?= $row['terjual'] > 0 ? '1' : '0' ?>">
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
          <?php if (!empty($row['kilometer'])): ?>
            <span><?= htmlspecialchars(number_format($row['kilometer'],0,',','.')) ?> km</span>
          <?php endif; ?>
          <?php if (!empty($row['transmisi'])): ?>
            <span><?= htmlspecialchars(ucwords($row['transmisi'])) ?></span>
          <?php endif; ?>
          <?php if (!empty($row['bahan_bakar'])): ?>
            <span><?= htmlspecialchars(ucwords($row['bahan_bakar'])) ?></span>
          <?php endif; ?>
        </div>
        <?php if (!empty($row['deskripsi'])): ?>
          <div class="car-desc"><?= htmlspecialchars($row['deskripsi']) ?></div>
        <?php endif; ?>
        <div class="car-price"><?= rupiah($row['harga']) ?></div>
        <div class="car-cta">
          <?php if ($row['terjual'] > 0): ?>
            <a href="#" style="pointer-events:none;opacity:.5;" onclick="event.stopPropagation();">Sudah Terjual</a>
          <?php else: ?>
            <a href="login.php" onclick="event.stopPropagation();">Hubungi Sales Kami</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endwhile; endif; ?>
</div>

<!-- Modal Detail Mobil -->
<div class="modal-overlay" id="carModal" onclick="if(event.target===this) closeDetail();">
  <div class="modal-box">
    <button class="modal-close" onclick="closeDetail()">&times;</button>
    <div class="modal-photo" id="modalPhoto"></div>
    <div class="modal-info">
      <span class="ribbon-sold" id="modalSold" style="display:none;">Terjual</span>
      <div class="modal-merek" id="modalMerek"></div>
      <div class="modal-type" id="modalType"></div>
      <div class="modal-meta" id="modalMeta"></div>
      <p class="modal-desc" id="modalDesc"></p>
      <div class="modal-price" id="modalPrice"></div>
      <div class="modal-cta" id="modalCta"></div>
    </div>
  </div>
</div>

<div class="catalog-footer">
  &copy; <?= date('Y') ?> Showroom Mobilku — Prestige Motors. Seluruh hak cipta dilindungi.
</div>

<script>
function openDetail(card) {
  const d = card.dataset;

  const photoEl = document.getElementById('modalPhoto');
  if (d.foto) {
    photoEl.innerHTML = '<img src="' + d.foto + '" alt="' + d.merek + '" onerror="this.parentElement.innerHTML=\'<span class=&quot;noimg&quot;>Foto Belum Tersedia</span>\'">';
  } else {
    photoEl.innerHTML = '<span class="noimg">Foto Belum Tersedia</span>';
  }

  document.getElementById('modalMerek').textContent = d.merek;
  document.getElementById('modalType').textContent = d.type;

  let metaHtml = '<span>' + d.tahun + '</span><span>' + d.warna + '</span><span>' + d.plat + '</span>';
  if (d.km) metaHtml += '<span>' + d.km + '</span>';
  if (d.transmisi) metaHtml += '<span>' + d.transmisi + '</span>';
  if (d.bahanbakar) metaHtml += '<span>' + d.bahanbakar + '</span>';
  document.getElementById('modalMeta').innerHTML = metaHtml;

  const descEl = document.getElementById('modalDesc');
  descEl.textContent = d.desc || '';
  descEl.style.display = d.desc ? 'block' : 'none';

  document.getElementById('modalPrice').textContent = d.harga;

  const soldBadge = document.getElementById('modalSold');
  const ctaEl = document.getElementById('modalCta');
  if (d.terjual === '1') {
    soldBadge.style.display = 'inline-block';
    ctaEl.innerHTML = '<a href="#" style="pointer-events:none;opacity:.5;">Sudah Terjual</a>';
  } else {
    soldBadge.style.display = 'none';
    ctaEl.innerHTML = '<a href="login.php">Hubungi Sales Kami</a>';
  }

  document.getElementById('carModal').classList.add('show');
  document.body.style.overflow = 'hidden';
}

function closeDetail() {
  document.getElementById('carModal').classList.remove('show');
  document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeDetail();
});
</script>

</body>
</html>
