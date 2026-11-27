<?php
// Expects $BASE and $ACTIVE to be set by the calling page
if (!isset($ACTIVE)) { $ACTIVE = ''; }
?>
<aside class="sidebar">
  <div class="brand">
    <div class="crest">&#9813;</div>
    <div class="title">Showroom<br>Mobilku</div>
    <div class="subtitle">Est. Prestige Motors</div>
  </div>
  <nav class="nav">
    <a href="<?= $BASE ?>index.php" class="<?= $ACTIVE=='dashboard'?'active':'' ?>"><span class="ic">&#8962;</span> Dashboard</a>
    <a href="<?= $BASE ?>kategori_mobil/index.php" class="<?= $ACTIVE=='mobil'?'active':'' ?>"><span class="ic">&#128663;</span> Kategori Mobil</a>
    <a href="<?= $BASE ?>penjualan/index.php" class="<?= $ACTIVE=='penjualan'?'active':'' ?>"><span class="ic">&#128179;</span> Penjualan</a>
    <a href="<?= $BASE ?>customer/index.php" class="<?= $ACTIVE=='customer'?'active':'' ?>"><span class="ic">&#128100;</span> Customer</a>
    <a href="<?= $BASE ?>staff/index.php" class="<?= $ACTIVE=='staff'?'active':'' ?>"><span class="ic">&#128188;</span> Staff</a>
    <a href="<?= $BASE ?>admin/index.php" class="<?= $ACTIVE=='admin'?'active':'' ?>"><span class="ic">&#128273;</span> Akun Admin</a>
    <a href="<?= $BASE ?>katalog.php" target="_blank"><span class="ic">&#128247;</span> Lihat Katalog Publik</a>
    <a href="<?= $BASE ?>logout.php" style="margin-top:20px;border-top:1px solid rgba(201,168,76,.3);padding-top:16px;"><span class="ic">&#10148;</span> Keluar</a>
  </nav>
</aside>
