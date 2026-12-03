<?php
/**
 * _navbar.php — Header bersama untuk semua halaman publik kelurahan.
 *
 * Butuh: $desa (array dari getDesaBySlug), $currentPage (opsional):
 *   'beranda' | 'data' | 'infografis' | 'kuesioner' | 'lingkungan' | 'berita' | 'admin'
 *
 * Juga menyediakan fungsi pageHero() untuk hero yang seragam di setiap halaman.
 * File ini identik di semua folder kelurahan; ubah di satu tempat lalu salin.
 */
$_navPage = $currentPage ?? '';
if ($_navPage === 'berita') $_navPage = 'beranda';

$_heroBg = !empty($desa['foto_background'])
    ? '../../uploads/background/' . $desa['foto_background']
    : '../../css/desa_header.jpg';

$_navItems = [
    'beranda'    => ['index.php',                'Beranda'],
    'data'       => ['data.php',                 'Data'],
    'infografis' => ['infografis.php',           'Infografis'],
    'kuesioner'  => ['kuesioner.php',            'Profil Kelurahan'],
    'lingkungan' => ['kuesioner-lingkungan.php', 'Data Lingkungan'],
];

if (!function_exists('pageHero')) {
    /**
     * Cetak hero halaman.
     *   title   : judul utama (wajib)
     *   lead    : satu kalimat penjelas
     *   crumb   : nama halaman untuk breadcrumb (null = beranda kelurahan)
     *   size    : 'page' (default) atau 'home'
     *   mark    : emoji/logo besar, hanya untuk size 'home'
     *   actions : HTML tombol/form di bawah judul
     */
    function pageHero(array $o): void {
        global $desa, $_heroBg;
        $size  = $o['size'] ?? 'page';
        $crumb = $o['crumb'] ?? null;
        ?>
<section class="page-hero page-hero--<?= e($size) ?>" style="background-image:url('<?= e($_heroBg) ?>')">
  <div class="container page-hero-inner">
    <nav class="page-hero-crumbs" aria-label="Breadcrumb">
      <a href="../../index.php">Kecamatan Muaradua</a>
      <span aria-hidden="true">/</span>
      <?php if ($crumb): ?>
        <a href="index.php">Kelurahan <?= e($desa['nama']) ?></a>
        <span aria-hidden="true">/</span>
        <span aria-current="page"><?= e($crumb) ?></span>
      <?php else: ?>
        <span aria-current="page">Kelurahan <?= e($desa['nama']) ?></span>
      <?php endif; ?>
    </nav>
    <?php if ($size === 'home' && !empty($o['mark'])): ?>
      <div class="page-hero-mark" aria-hidden="true"><?= e($o['mark']) ?></div>
    <?php endif; ?>
    <h1><?= e($o['title']) ?></h1>
    <?php if (!empty($o['lead'])): ?><p class="page-hero-lead"><?= e($o['lead']) ?></p><?php endif; ?>
    <?php if (!empty($o['actions'])): ?><div class="page-hero-actions"><?= $o['actions'] ?></div><?php endif; ?>
  </div>
  <svg class="page-hero-terrace" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
    <path class="terrace-back"  d="M0,30 C140,22 240,10 380,12 S600,30 720,24 S940,6 1080,8 S1300,22 1440,14 L1440,80 L0,80 Z"/>
    <path class="terrace-front" d="M0,50 C120,42 200,32 320,32 S520,46 640,42 S860,24 980,26 S1220,42 1440,32 L1440,80 L0,80 Z"/>
  </svg>
</section>
        <?php
    }
}
?>
<div class="site-topbar">
  <div class="container site-topbar-inner">
    <span>Pemerintah Kecamatan Muaradua, Kabupaten OKU Selatan</span>
    <a href="../../index.php">&larr; Portal Kecamatan</a>
  </div>
</div>
<header class="site-header">
  <div class="container site-header-inner">
    <a href="index.php" class="site-brand">
      <span class="site-brand-mark" aria-hidden="true"><?= e($desa['emoji']) ?></span>
      <span class="site-brand-text">
        <strong>Kelurahan <?= e($desa['nama']) ?></strong>
        <small>Kecamatan Muaradua, OKU Selatan</small>
      </span>
    </a>
    <button class="site-menu-btn" id="siteMenuBtn" type="button" aria-expanded="false" aria-controls="siteNav">
      <span class="site-menu-icon" aria-hidden="true"></span>
      <span class="sr-only">Buka menu</span>
    </button>
    <nav class="site-nav" id="siteNav" aria-label="Menu kelurahan">
      <?php foreach ($_navItems as $key => [$href, $label]): ?>
        <a href="<?= $href ?>"<?= $_navPage === $key ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="login.php" class="site-nav-admin<?= $_navPage === 'admin' ? ' active' : '' ?>">Masuk Admin</a>
    </nav>
  </div>
</header>
<script>
(function () {
  var btn = document.getElementById('siteMenuBtn');
  var nav = document.getElementById('siteNav');
  if (!btn || !nav) return;
  btn.addEventListener('click', function () {
    var open = nav.classList.toggle('open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
})();
</script>
