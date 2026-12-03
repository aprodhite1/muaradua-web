<?php
require_once 'config/db.php';
require_once 'config/helpers.php';

$stmt  = $pdo->query("SELECT * FROM desa ORDER BY nama ASC");
$desas = $stmt->fetchAll();
$totalPenduduk = $pdo->query("SELECT IFNULL(SUM(penduduk_total),0) FROM desa")->fetchColumn();
$totalDesa     = count($desas);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kecamatan Muaradua – Portal Informasi Kelurahan</title>
  <meta name="description" content="Portal informasi terpadu kelurahan di Kecamatan Muaradua, Kabupaten OKU Selatan, Sumatera Selatan."/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<body>

  <?php $kecPage = 'beranda'; require '_kec_header.php'; ?>

  <!-- ===================== HERO ===================== -->
  <section class="page-hero page-hero--home page-hero--kec" style="background-image:url('css/header_landscape.jpg')">
    <div class="container page-hero-inner">
      <p class="page-hero-place">Kabupaten Ogan Komering Ulu Selatan, Sumatera Selatan</p>
      <h1>Kecamatan Muaradua</h1>
      <p class="page-hero-lead">Portal data kependudukan, profil, dan potensi seluruh kelurahan di Kecamatan Muaradua.</p>
      <div class="page-hero-actions">
        <a href="#desa" class="hero-btn">Pilih kelurahan</a>
        <a href="rekap-kuesioner.php" class="hero-btn hero-btn--ghost">Rekap kuesioner kecamatan</a>
      </div>
      <dl class="hero-figures">
        <div><dt>Kelurahan</dt><dd><?= $totalDesa ?></dd></div>
        <div><dt>Penduduk</dt><dd><?= fmtNum($totalPenduduk) ?></dd></div>
        <div><dt>Luas wilayah</dt><dd>64,2 km²</dd></div>
      </dl>
    </div>
    <svg class="page-hero-terrace" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
      <path class="terrace-back"  d="M0,30 C140,22 240,10 380,12 S600,30 720,24 S940,6 1080,8 S1300,22 1440,14 L1440,80 L0,80 Z"/>
      <path class="terrace-front" d="M0,50 C120,42 200,32 320,32 S520,46 640,42 S860,24 980,26 S1220,42 1440,32 L1440,80 L0,80 Z"/>
    </svg>
  </section>

  <!-- ===================== DESA GRID ===================== -->
  <section id="desa" style="padding:4rem 0;">
    <div class="container">
      <div class="kec-section-head">
        <h2>Kelurahan di Kecamatan Muaradua</h2>
        <p>Pilih kelurahan untuk melihat profil, data kependudukan, dan infografisnya.</p>
      </div>

      <!-- Search Box -->
      <div class="kec-search">
        <span class="kec-search-icon" aria-hidden="true">🔍</span>
        <label for="searchDesa" class="sr-only">Cari kelurahan</label>
        <input type="text" id="searchDesa" class="kec-search-input" placeholder="Cari nama kelurahan" oninput="filterDesa(this.value)"/>
      </div>
      <p id="desaEmpty" class="kec-empty" hidden>Tidak ada kelurahan dengan nama itu. Coba ejaan lain.</p>

      <!-- Village Grid -->
      <div class="kec-village-grid" id="desaGrid">
        <?php foreach($desas as $d): ?>
        <a href="muaradua/<?= e($d['slug']) ?>/index.php" class="kec-village-card" data-nama="<?= strtolower(e($d['nama'])) ?>">
          <div class="kec-village-card-top" style="background:<?= e($d['color_gradient']) ?>">
            <div class="kec-village-card-emoji"><?= e($d['emoji']) ?></div>
          </div>
          <div class="kec-village-card-body">
            <h3 class="kec-village-card-name"><?= e($d['nama']) ?></h3>
            <div class="kec-village-card-meta">
              <span>👤 <?= e($d['kepala_desa']) ?></span>
            </div>
            <div class="kec-village-card-meta">
              <span>📐 <?= e($d['luas_wilayah']) ?></span>
              <span>🏘️ <?= (int)$d['jumlah_rt'] ?> RT / <?= (int)$d['jumlah_rw'] ?> RW</span>
            </div>
            <div class="kec-village-card-stat">👥 <?= fmtNum($d['penduduk_total']) ?> Jiwa</div>
          </div>
          <div class="kec-village-card-footer">Buka halaman kelurahan</div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===================== TENTANG ===================== -->
  <section id="tentang" style="background:var(--white);padding:4.5rem 0;">
    <div class="container">
      <div class="grid-2" style="gap:3rem;align-items:center;">
        <div class="animate-fade-in-up">
          <h2 style="margin-bottom:1rem;">Tentang Kecamatan Muaradua</h2>
          <p style="margin-bottom:1rem;">Kecamatan Muaradua adalah pusat pemerintahan Kabupaten Ogan Komering Ulu (OKU) Selatan, Provinsi Sumatera Selatan, dengan potensi pertanian dan sumber daya alam yang melimpah.</p>
          <p>Dengan <?= $totalDesa ?> kelurahan yang tersebar di wilayah seluas 64,2 km², kecamatan ini terus berkembang dalam peningkatan kesejahteraan masyarakat.</p>
          <div class="stats-grid" style="margin-top:1.75rem;grid-template-columns:1fr 1fr 1fr;">
            <div class="stat-card" style="flex-direction:column;gap:.5rem;text-align:center;">
              <div style="font-size:2rem;">🏘️</div>
              <div style="font-size:1.5rem;font-weight:800;color:var(--primary)"><?= $totalDesa ?></div>
              <div style="font-size:.8rem;color:var(--text-light)">Kelurahan</div>
            </div>
            <div class="stat-card" style="flex-direction:column;gap:.5rem;text-align:center;">
              <div style="font-size:2rem;">👥</div>
              <div style="font-size:1.5rem;font-weight:800;color:var(--primary)"><?= fmtNum($totalPenduduk) ?></div>
              <div style="font-size:.8rem;color:var(--text-light)">Penduduk</div>
            </div>
            <div class="stat-card" style="flex-direction:column;gap:.5rem;text-align:center;">
              <div style="font-size:2rem;">📐</div>
              <div style="font-size:1.5rem;font-weight:800;color:var(--primary)">64,2</div>
              <div style="font-size:.8rem;color:var(--text-light)">km² Luas</div>
            </div>
          </div>
        </div>
        <div style="text-align:center;font-size:7rem;filter:drop-shadow(0 12px 32px rgba(29,78,137,.15))">🏔️</div>
      </div>
    </div>
  </section>

  <!-- ===================== LAYANAN ===================== -->
  <section id="layanan" style="padding:4.5rem 0;">
    <div class="container">
      <div class="kec-section-head">
        <h2>Layanan informasi publik</h2>
        <p>Informasi yang bisa Anda temukan di halaman setiap kelurahan.</p>
      </div>
      <div class="grid-4">
        <div class="kec-service-card">
          <div class="kec-service-icon" style="background:rgba(29,78,137,.1);color:var(--primary)">📊</div>
          <h4>Data Kependudukan</h4>
          <p>Statistik penduduk, KK, dan demografi per kelurahan</p>
        </div>
        <div class="kec-service-card">
          <div class="kec-service-icon" style="background:rgba(121,180,67,.1);color:var(--green-dark)">🌾</div>
          <h4>Potensi Kelurahan</h4>
          <p>Informasi potensi pertanian, ekonomi, dan wisata</p>
        </div>
        <div class="kec-service-card">
          <div class="kec-service-icon" style="background:rgba(232,130,12,.1);color:var(--accent-dark)">📈</div>
          <h4>Infografis</h4>
          <p>Visualisasi data kelurahan dalam format yang mudah dipahami</p>
        </div>
        <div class="kec-service-card">
          <div class="kec-service-icon" style="background:rgba(192,57,43,.1);color:var(--red)">🏥</div>
          <h4>Layanan Kesehatan</h4>
          <p>Data fasilitas dan layanan kesehatan tiap kelurahan</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== FOOTER ===================== -->
  <?php require '_kec_footer.php'; ?>

  <script>
    function filterDesa(q) {
      const val = q.toLowerCase();
      let shown = 0;
      document.querySelectorAll('.kec-village-card').forEach(c => {
        const ok = c.dataset.nama.includes(val);
        c.style.display = ok ? '' : 'none';
        if (ok) shown++;
      });
      const empty = document.getElementById('desaEmpty');
      if (empty) empty.hidden = shown > 0;
    }
  </script>
</body>
</html>
