<?php
/**
 * _navbar.php &#8212; Navbar terpusat untuk semua halaman publik desa.
 * Variabel yang dibutuhkan: $desa (array), $currentPage (string: 'beranda'|'data'|'infografis'|'kuesioner')
 * Di-include setelah $desa tersedia.
 */
$_navPage = $currentPage ?? '';
$_heroBg  = !empty($desa['foto_background']) ? '../../uploads/background/' . $desa['foto_background'] : '../../css/desa_header.jpg';
?>
<style>
  /* Dynamically set background image from admin settings */
  body .village-hero,
  body .data-hero,
  body .infografis-hero,
  body .kq-hero,
  body .kc-hero,
  body .berita-hero {
    background-image: url('<?= e($_heroBg) ?>') !important;
    background-position: center center !important;
    background-size: cover !important;
    background-repeat: no-repeat !important;
    color: #ffffff !important;
  }

  /* Force pure white font color and text shadow for crisp readability on all hero banners */
  body .village-hero .container,
  body .data-hero .container,
  body .infografis-hero .container,
  body .kq-hero .container,
  body .kc-hero .container,
  body .berita-hero .container,
  body .village-hero-inner,
  body .village-hero-text,
  body .village-hero-icon,
  body .kq-hero-inner {
    position: relative !important;
    z-index: 10 !important;
  }

  body .village-hero *,
  body .data-hero *,
  body .infografis-hero *,
  body .kq-hero *,
  body .kc-hero *,
  body .berita-hero * {
    color: #ffffff !important;
    opacity: 1 !important;
  }

  body .village-hero h1,
  body .data-hero h1,
  body .infografis-hero h1,
  body .kq-hero h1,
  body .kc-hero h1,
  body .berita-hero h1,
  body .village-hero p,
  body .data-hero p,
  body .infografis-hero p,
  body .kq-hero p,
  body .kc-hero p,
  body .berita-hero p,
  body .village-hero .eyebrow,
  body .data-hero .eyebrow,
  body .infografis-hero .eyebrow,
  body .kq-hero .eyebrow,
  body .kc-hero .eyebrow,
  body .berita-hero .eyebrow,
  body .village-hero .breadcrumb,
  body .village-hero .breadcrumb a,
  body .infografis-hero .breadcrumb,
  body .infografis-hero .breadcrumb a,
  body .berita-hero .meta,
  body .berita-hero .meta span {
    color: #ffffff !important;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.85), 0 1px 3px rgba(0, 0, 0, 0.95) !important;
  }

  /* Overlay enhancement: dark gradient blend for high-contrast backdrop */
  body .village-hero::before,
  body .data-hero::before,
  body .infografis-hero::before,
  body .kq-hero::before,
  body .kc-hero::before,
  body .berita-hero::before {
    content: '' !important;
    position: absolute !important;
    inset: 0 !important;
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.65) 0%, rgba(26, 58, 92, 0.72) 100%) !important;
    pointer-events: none !important;
    z-index: 1 !important;
  }

  /* Hero button contrast & hover styling */
  body .village-hero .btn-ghost,
  body .data-hero .btn-ghost,
  body .infografis-hero .btn-ghost,
  body .kq-hero .btn-ghost,
  body .berita-hero .btn-ghost {
    background: rgba(255, 255, 255, 0.22) !important;
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.5) !important;
    backdrop-filter: blur(8px) !important;
    -webkit-backdrop-filter: blur(8px) !important;
    text-shadow: none !important;
  }
  body .village-hero .btn-ghost:hover,
  body .data-hero .btn-ghost:hover,
  body .infografis-hero .btn-ghost:hover,
  body .kq-hero .btn-ghost:hover,
  body .berita-hero .btn-ghost:hover {
    background: #ffffff !important;
    color: #0f172a !important;
    border-color: #ffffff !important;
  }
</style>
<header class="village-header">
  <div class="container">
    <a href="index.php" class="village-header-brand">
      <div class="village-header-logo"><?= e($desa['emoji']) ?></div>
      <div>
        <div class="village-header-title">Kelurahan <?= e($desa['nama']) ?></div>
        <div class="village-header-sub">Kecamatan Muaradua, OKU Selatan</div>
      </div>
    </a>
    <button class="hamburger" id="hamburgerBtn">&#9776;</button>
    <nav class="village-nav" id="villageNav">
      <a href="index.php"    <?= $_navPage==='beranda'    ?'class="active"':'' ?>>&#127968; Beranda</a>
      <a href="data.php"     <?= $_navPage==='data'       ?'class="active"':'' ?>>&#128202; Data Kelurahan</a>
      <a href="infografis.php" <?= $_navPage==='infografis'?'class="active"':'' ?>>&#128200; Infografis</a>
      <a href="kuesioner.php"           <?= $_navPage==='kuesioner'  ?'class="active"':'' ?>>&#128203; Kuesioner Kelurahan</a>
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
