<?php
/**
 * _kec_header.php — Header bersama untuk halaman tingkat kecamatan.
 * Variabel opsional: $kecPage ('beranda' | 'rekap')
 * Tampilannya sama dengan header kelurahan (muaradua/<slug>/_navbar.php).
 */
$_kecPage = $kecPage ?? '';
$_kecHome = ($_kecPage === 'beranda') ? '' : 'index.php';
?>
<div class="site-topbar">
  <div class="container site-topbar-inner">
    <span>Pemerintah Kecamatan Muaradua, Kabupaten OKU Selatan</span>
    <a href="https://www.okuselatankab.go.id" target="_blank" rel="noopener">Situs Kabupaten OKU Selatan</a>
  </div>
</div>

<header class="site-header">
  <div class="container site-header-inner">
    <a href="index.php" class="site-brand">
      <span class="site-brand-mark" aria-hidden="true">🏛️</span>
      <span class="site-brand-text">
        <strong>Kecamatan Muaradua</strong>
        <small>Kabupaten OKU Selatan, Sumatera Selatan</small>
      </span>
    </a>
    <button class="site-menu-btn" id="siteMenuBtn" type="button" aria-expanded="false" aria-controls="siteNav">
      <span class="site-menu-icon" aria-hidden="true"></span>
      <span class="sr-only">Buka menu</span>
    </button>
    <nav class="site-nav" id="siteNav" aria-label="Menu kecamatan">
      <a href="index.php"<?= $_kecPage === 'beranda' ? ' class="active" aria-current="page"' : '' ?>>Beranda</a>
      <a href="<?= $_kecHome ?>#desa">Kelurahan</a>
      <a href="<?= $_kecHome ?>#tentang">Tentang</a>
      <a href="<?= $_kecHome ?>#layanan">Layanan</a>
      <a href="rekap-kuesioner.php"<?= $_kecPage === 'rekap' ? ' class="active" aria-current="page"' : '' ?>>Rekap Kuesioner</a>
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
  nav.querySelectorAll('a[href*="#"]').forEach(function (a) {
    a.addEventListener('click', function () { nav.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); });
  });
})();
</script>
