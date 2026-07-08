<?php
/**
 * _navbar.php &#8212; Navbar terpusat untuk semua halaman publik desa.
 * Variabel yang dibutuhkan: $desa (array), $currentPage (string: 'beranda'|'data'|'infografis'|'kuesioner')
 * Di-include setelah $desa tersedia.
 */
$_navPage = $currentPage ?? '';
?>
<style>
  /* Dynamically style the overlay for all heroes of this village */
  body .village-hero::before,
  body .data-hero::before,
  body .infografis-hero::before,
  body .kq-hero::before,
  body .kc-hero::before {
    content: '' !important;
    position: absolute !important;
    inset: 0 !important;
    background: <?= e(
      preg_replace(
        '/linear-gradient\(135deg,([^,]+),([^)]+)\)/',
        'linear-gradient(135deg, $1cc 0%, $2aa 100%)',
        $desa['color_gradient']
      )
    ) ?> !important;
    mix-blend-mode: multiply !important;
    pointer-events: none !important;
    z-index: 1 !important;
  }
</style>
<header class="village-header">
  <div class="container">
    <a href="index.php" class="village-header-brand">
      <div class="village-header-logo"><?= e($desa['emoji']) ?></div>
      <div>
        <div class="village-header-title">Desa <?= e($desa['nama']) ?></div>
        <div class="village-header-sub">Kecamatan Muaradua, OKU Selatan</div>
      </div>
    </a>
    <button class="hamburger" id="hamburgerBtn">&#9776;</button>
    <nav class="village-nav" id="villageNav">
      <a href="index.php"    <?= $_navPage==='beranda'    ?'class="active"':'' ?>>&#127968; Beranda</a>
      <a href="data.php"     <?= $_navPage==='data'       ?'class="active"':'' ?>>&#128202; Data Desa</a>
      <a href="infografis.php" <?= $_navPage==='infografis'?'class="active"':'' ?>>&#128200; Infografis</a>
      <a href="kuesioner.php"           <?= $_navPage==='kuesioner'  ?'class="active"':'' ?>>&#128203; Kuesioner Desa</a>
      <a href="kuesioner-lingkungan.php" <?= $_navPage==='lingkungan' ?'class="active"':'' ?>>&#127960;&#65039; Data Lingkungan</a>
      <a href="login.php" class="btn-login<?= $_navPage==='admin'?' active':'' ?>">&#128272; Admin</a>
    </nav>
  </div>
</header>
<script>
// Hamburger toggle &#8212; bisa dipanggil berkali-kali tanpa konflik
(function(){
  var btn = document.getElementById('hamburgerBtn');
  var nav = document.getElementById('villageNav');
  if (btn && nav) {
    btn.addEventListener('click', function(){ nav.classList.toggle('open'); });
  }
})();
</script>
