<?php
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$slug = getSlugFromPath();
$desa = getDesaBySlug($pdo, $slug);
if (!$desa) { http_response_code(404); die('<h2>Desa tidak ditemukan.</h2>'); }

// Ambil berita terbaru dari DB (fallback ke pengumuman jika berita belum ada)
$stmt_berita = $pdo->prepare("SELECT * FROM berita WHERE desa_id = ? ORDER BY tanggal DESC, id DESC LIMIT 5");
$stmt_berita->execute([$desa['id']]);
$beritas = $stmt_berita->fetchAll();

if (empty($beritas)) {
    $stmt_peng = $pdo->prepare("SELECT id, judul, tanggal, NULL AS foto, '' AS isi FROM pengumuman WHERE desa_id = ? AND aktif = 1 ORDER BY tanggal DESC LIMIT 5");
    $stmt_peng->execute([$desa['id']]);
    $beritas = $stmt_peng->fetchAll();
}

// Ambil foto desa
$stmt_foto = $pdo->prepare("SELECT id, judul, filename FROM foto_desa WHERE desa_id = ? ORDER BY urutan ASC, id ASC");
$stmt_foto->execute([$desa['id']]);
$fotos = $stmt_foto->fetchAll();

$base = desaBaseUrl($slug);

// Variabel data tersinkronisasi dari Admin
$heroBg        = !empty($desa['foto_background']) ? '../../uploads/background/' . $desa['foto_background'] : '../../css/desa_header.jpg';
$pendudukTotal = !empty($desa['jumlah_penduduk']) ? (int)$desa['jumlah_penduduk'] : (int)($desa['penduduk_total'] ?? 0);
$namaLurah     = !empty($desa['nama_lurah']) ? $desa['nama_lurah'] : (!empty($desa['kepala_desa']) ? $desa['kepala_desa'] : '-');
$luasWilayah   = !empty($desa['luas_wilayah']) ? (float)$desa['luas_wilayah'] : 0;
$jumlahRt      = (int)($desa['jumlah_rt'] ?? 0);
$jumlahLing    = (int)($desa['jumlah_lingkungan'] ?? (int)($desa['jumlah_rw'] ?? 0));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kelurahan <?= e($desa['nama']) ?> &#8211; Kecamatan Muaradua</title>
  <meta name="description" content="Website resmi Kelurahan <?= e($desa['nama']) ?>, Kecamatan Muaradua, OKU Selatan." />
  <link rel="stylesheet" href="../../css/style.css" />
  <style>
    body { background: var(--bg-light); }
    /* ===== VILLAGE HERO &#8211; foto pemandangan ===== */
    .village-hero {
      background: url('<?= e($heroBg) ?>') center center / cover no-repeat;
      color: var(--white);
      padding: 4rem 0 6rem;
      position: relative;
      overflow: hidden;
    }
    /* Overlay gradasi warna khas tiap desa */
    .village-hero::before {
      content: '';
      position: absolute; inset: 0;
      background: <?= e(
        preg_replace(
          '/linear-gradient\(135deg,([^,]+),([^)]+)\)/',
          'linear-gradient(135deg, $1cc 0%, $2aa 100%)',
          $desa['color_gradient']
        )
      ) ?>;
      mix-blend-mode: multiply;
    }
    /* Gradasi gelap tambahan di bawah agar konten terbaca */
    .village-hero::after {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(
        to bottom,
        rgba(0,0,0,0.25) 0%,
        rgba(0,0,0,0.10) 40%,
        rgba(0,0,0,0.35) 100%
      );
      pointer-events: none;
    }
    .village-hero-inner { position:relative; z-index:1; display:flex; align-items:center; gap:2rem; }
    .village-hero-icon {
      font-size: 5rem;
      flex-shrink: 0;
      filter: drop-shadow(0 4px 16px rgba(0,0,0,0.4));
    }
    .village-hero-text h1 { color:var(--white); margin-bottom:.5rem; text-shadow: 0 2px 12px rgba(0,0,0,0.4); }
    .village-hero-text p { color:rgba(255,255,255,.92); text-shadow: 0 1px 6px rgba(0,0,0,0.3); }
    .village-hero-wave { position:absolute; bottom:-2px; left:0; width:100%; line-height:0; z-index:2; }
    .quick-stats { margin-top:-3rem; position:relative; z-index:2; margin-bottom:2rem; }
    .update-item { display:flex; gap:1rem; align-items:flex-start; padding:1rem 0; border-bottom:1px solid var(--border); }
    .update-item:last-child { border-bottom:none; }
    .update-dot { width:10px; height:10px; border-radius:50%; background:var(--primary); margin-top:.4rem; flex-shrink:0; }
    .profile-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    .profile-item { padding:1rem; background:var(--bg-section); border-radius:var(--radius-sm); }
    .profile-item label { font-size:.75rem; color:var(--text-light); font-weight:600; text-transform:uppercase; letter-spacing:.06em; }
    .profile-item p { font-size:.95rem; font-weight:600; color:var(--text-dark); margin-top:.25rem; }

    /* ===== BERITA CARD 1:2 RATIO LAYOUT ===== */
    .news-card-grid { display:flex; flex-direction:column; gap:1.25rem; }
    .news-card-item {
      display: grid;
      grid-template-columns: 1fr 2fr;
      gap: 1.25rem;
      padding-bottom: 1.25rem;
      border-bottom: 1px solid var(--border);
      text-decoration: none;
      color: inherit;
      align-items: center;
      transition: transform .2s ease;
    }
    .news-card-item:last-child { border-bottom: none; padding-bottom: 0; }
    .news-card-item:hover { transform: translateY(-2px); }
    .news-card-img {
      width: 100%;
      aspect-ratio: 16 / 10;
      border-radius: 10px;
      overflow: hidden;
      background: var(--bg-section);
      border: 1px solid var(--border);
      box-shadow: 0 2px 8px rgba(0,0,0,.06);
    }
    .news-card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform .3s ease;
    }
    .news-card-item:hover .news-card-img img { transform: scale(1.06); }
    .news-card-placeholder {
      width: 100%;
      aspect-ratio: 16 / 10;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--primary, #1E3A5F) 0%, #2D5F8A 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 2.2rem;
      box-shadow: 0 2px 8px rgba(0,0,0,.06);
    }
    .news-card-title {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--text-dark);
      line-height: 1.35;
      margin-bottom: .3rem;
      transition: color .15s;
    }
    .news-card-item:hover .news-card-title { color: var(--primary); }
    @media (max-width: 580px) {
      .news-card-item { grid-template-columns: 1fr; gap: .75rem; }
    }

    /* ===== FOTO GALLERY ===== */
    .foto-section {
      padding: 4rem 0;
      background: linear-gradient(180deg, var(--white) 0%, #f0f4f8 100%);
    }
    .foto-section-header {
      display:flex; align-items:center; justify-content:space-between;
      margin-bottom: 2rem;
    }

    /* Grid layout utama */
    .foto-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.25rem;
      margin-bottom: 1.5rem;
    }

    /* BINGKAI FOTO &#8212; aspect-ratio tetap 4:3 */
    .foto-frame {
      position: relative;
      aspect-ratio: 4 / 3;
      border-radius: 12px;
      overflow: hidden;
      background: #1a1a2e;
      box-shadow: 0 4px 16px rgba(0,0,0,.12), 0 0 0 3px rgba(255,255,255,.8), 0 0 0 5px #dde3ea;
      cursor: pointer;
      transition: transform .25s ease, box-shadow .25s ease;
    }
    .foto-frame:hover {
      transform: translateY(-6px) scale(1.02);
      box-shadow: 0 12px 32px rgba(0,0,0,.2), 0 0 0 3px rgba(255,255,255,.9), 0 0 0 5px var(--primary);
    }

    /* Gambar mengisi bingkai sepenuhnya */
    .foto-frame img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform .4s ease;
    }
    .foto-frame:hover img { transform: scale(1.06); }

    /* Overlay gradient + caption bawah */
    .foto-frame-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0,0,0,.75) 0%, rgba(0,0,0,.15) 50%, transparent 100%);
      opacity: 0;
      transition: opacity .3s ease;
      display: flex;
      align-items: flex-end;
    }
    .foto-frame:hover .foto-frame-overlay { opacity: 1; }
    .foto-frame-caption {
      color: #fff;
      font-size: .85rem;
      font-weight: 600;
      padding: .75rem 1rem;
      width: 100%;
      text-shadow: 0 1px 3px rgba(0,0,0,.5);
    }

    /* Badge nomor pojok kanan atas */
    .foto-frame-badge {
      position: absolute;
      top: 10px;
      right: 10px;
      background: rgba(255,255,255,.2);
      backdrop-filter: blur(6px);
      color: #fff;
      font-size: .7rem;
      font-weight: 700;
      padding: .2rem .55rem;
      border-radius: 20px;
      border: 1px solid rgba(255,255,255,.4);
    }

    /* Ikon zoom di tengah saat hover */
    .foto-frame-zoom {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transition: opacity .3s ease;
      font-size: 2rem;
      pointer-events: none;
    }
    .foto-frame:hover .foto-frame-zoom { opacity: 1; }

    /* Caption label di bawah bingkai */
    .foto-frame-label {
      margin-top: .6rem;
      font-size: .82rem;
      font-weight: 600;
      color: var(--text-dark);
      text-align: center;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      padding: 0 .25rem;
    }

    /* Navigasi carousel */
    .foto-nav {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 1rem;
      margin-top: 1.5rem;
    }
    .foto-nav-btn {
      width: 44px; height: 44px;
      border-radius: 50%;
      border: 2px solid var(--border);
      background: var(--white);
      cursor: pointer;
      display: flex; align-items:center; justify-content:center;
      font-size: 1.1rem;
      transition: var(--transition);
      box-shadow: 0 2px 8px rgba(0,0,0,.1);
    }
    .foto-nav-btn:hover { background: var(--primary); color: #fff; border-color: var(--primary); }
    .foto-dots {
      display: flex;
      gap: .4rem;
    }
    .foto-dot {
      width: 8px; height: 8px;
      border-radius: 50%;
      background: var(--border);
      cursor: pointer;
      transition: background .2s, transform .2s;
    }
    .foto-dot.active { background: var(--primary); transform: scale(1.3); }

    /* Kosong */
    .foto-empty {
      text-align:center; padding:4rem 1rem;
      color: var(--text-light);
      background: var(--bg-section);
      border-radius: 14px;
      border: 2px dashed var(--border);
    }
    .foto-empty .foto-empty-icon { font-size:3rem; margin-bottom:.75rem; }

    /* Lightbox */
    .foto-lightbox {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,.92);
      z-index: 9999;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      animation: lbFadeIn .2s ease;
    }
    .foto-lightbox.open { display: flex; }
    @keyframes lbFadeIn { from{opacity:0} to{opacity:1} }
    .lb-inner {
      position: relative;
      max-width: 90vw;
      max-height: 90vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: .75rem;
    }
    .lb-inner img {
      max-width: 90vw;
      max-height: 80vh;
      object-fit: contain;
      border-radius: 10px;
      box-shadow: 0 8px 40px rgba(0,0,0,.5);
      border: 3px solid rgba(255,255,255,.15);
    }
    .lb-caption {
      color: rgba(255,255,255,.9);
      font-size: .9rem;
      font-weight: 600;
      text-align: center;
    }
    .lb-counter {
      color: rgba(255,255,255,.5);
      font-size: .78rem;
    }
    .lb-close {
      position: fixed;
      top: 1rem; right: 1.25rem;
      color: #fff;
      font-size: 2rem;
      cursor: pointer;
      background: rgba(255,255,255,.1);
      border: none;
      width: 44px; height: 44px;
      border-radius: 50%;
      display: flex; align-items:center; justify-content:center;
      transition: background .2s;
      line-height: 1;
    }
    .lb-close:hover { background: rgba(255,255,255,.25); }
    .lb-prev, .lb-next {
      position: fixed;
      top: 50%; transform: translateY(-50%);
      color: #fff;
      font-size: 1.5rem;
      cursor: pointer;
      background: rgba(255,255,255,.1);
      border: none;
      width: 50px; height: 50px;
      border-radius: 50%;
      display: flex; align-items:center; justify-content:center;
      transition: background .2s;
    }
    .lb-prev { left: 1rem; }
    .lb-next { right: 1rem; }
    .lb-prev:hover, .lb-next:hover { background: rgba(255,255,255,.25); }

    /* Responsive */
    @media(max-width:768px){
      .foto-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
    }
    @media(max-width:480px){
      .foto-grid { grid-template-columns: 1fr 1fr; gap: .75rem; }
      .lb-prev { left: .25rem; } .lb-next { right: .25rem; }
    }
    @media(max-width:600px){ .village-hero-inner{flex-direction:column;text-align:center;} .profile-grid{grid-template-columns:1fr;} }
  </style>
</head>
<body>

<?php $currentPage = 'beranda'; require '_navbar.php'; ?>

  <!-- HERO -->
  <section class="village-hero">
    <div class="container">
      <div class="village-hero-inner animate-fade-in-up">
        <div class="village-hero-icon"><?= e($desa['emoji']) ?></div>
        <div class="village-hero-text">
          <div class="eyebrow" style="font-size:.8rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:#fff;margin-bottom:.5rem;">&#127963;&#65039; Kecamatan Muaradua &#183; OKU Selatan</div>
          <h1>Kelurahan <?= e($desa['nama']) ?></h1>
          <p><?= e($desa['deskripsi'] ?: 'Selamat datang di portal informasi resmi Kelurahan ' . $desa['nama']) ?></p>
          <div style="margin-top:1.5rem;display:flex;gap:1rem;flex-wrap:wrap;">
            <a href="data.php" class="btn btn-ghost">&#128202; Data Kelurahan</a>
            <a href="infografis.php" class="btn" style="background:var(--accent);color:#fff;">&#128200; Infografis</a>
            <a href="kuesioner.php" class="btn btn-ghost">&#128203; Profil Kelurahan</a>
            <a href="#foto-desa" class="btn btn-ghost">&#128247; Foto Kelurahan</a>
          </div>
        </div>
      </div>
    </div>
    <div class="village-hero-wave">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none">
        <path fill="#F4F7FB" d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z"/>
      </svg>
    </div>
  </section>

  <!-- STATISTIK CEPAT -->
  <div class="container quick-stats animate-fade-in-up delay-2">
    <div class="stats-grid">
      <div class="stat-card"><div class="stat-icon blue">&#128101;</div><div class="stat-info"><h4>Total Penduduk</h4><div class="value"><?= fmtNum($pendudukTotal) ?></div><div class="sub">jiwa terdata</div></div></div>
      <div class="stat-card"><div class="stat-icon orange">&#127968;</div><div class="stat-info"><h4>Kepala Keluarga</h4><div class="value"><?= fmtNum($desa['jumlah_kk'] ?? 0) ?></div><div class="sub">KK terdaftar</div></div></div>
      <div class="stat-card"><div class="stat-icon green">&#128208;</div><div class="stat-info"><h4>Luas Wilayah</h4><div class="value"><?= $luasWilayah > 0 ? $luasWilayah . ' km²' : '-' ?></div><div class="sub">luas total kelurahan</div></div></div>
      <div class="stat-card"><div class="stat-icon red">&#127960;&#65039;</div><div class="stat-info"><h4>Wilayah Admin</h4><div class="value"><?= $jumlahRt ?> RT</div><div class="sub"><?= $jumlahLing ?> Dusun/Lingkungan</div></div></div>
    </div>
  </div>

  <!-- KONTEN UTAMA -->
  <div class="container" style="padding-bottom:3rem;">
    <div class="grid-2 mt-4">

      <!-- Profil Desa -->
      <div class="card animate-fade-in-up delay-1">
        <div class="card-header">&#127963;&#65039; Profil Kelurahan</div>
        <div class="card-body">
          <div class="profile-grid">
            <div class="profile-item"><label>Nama Kelurahan</label><p><?= e($desa['nama']) ?></p></div>
            <div class="profile-item"><label>Kecamatan</label><p>Muaradua</p></div>
            <div class="profile-item"><label>Kabupaten</label><p>OKU Selatan</p></div>
            <div class="profile-item"><label>Provinsi</label><p>Sumatera Selatan</p></div>
            <div class="profile-item"><label>Lurah / Kepala Kelurahan</label><p><?= e($namaLurah) ?></p></div>
            <div class="profile-item"><label>Jumlah Penduduk</label><p><?= fmtNum($pendudukTotal) ?> jiwa</p></div>
            <div class="profile-item"><label>Jumlah RT</label><p><?= $jumlahRt ?> RT</p></div>
            <div class="profile-item"><label>Dusun / Lingkungan</label><p><?= $jumlahLing ?> Dusun</p></div>
          </div>
          <a href="data.php" class="btn btn-outline mt-3 w-full" style="justify-content:center;">Lihat Data Lengkap &#8594;</a>
        </div>
      </div>

      <!-- Berita & Informasi Terbaru -->
      <div class="card animate-fade-in-up delay-2">
        <div class="card-header">&#128240; Berita &amp; Informasi Terbaru</div>
        <div class="card-body">
          <?php if (empty($beritas)): ?>
            <p class="text-light" style="text-align:center;padding:1rem;">Belum ada berita atau pengumuman.</p>
          <?php else: ?>
            <div class="news-card-grid">
              <?php foreach ($beritas as $i => $b): ?>
              <a href="detail_berita.php?id=<?= (int)$b['id'] ?>" class="news-card-item">
                <?php if(!empty($b['foto'])): ?>
                  <div class="news-card-img">
                    <img src="../../uploads/berita/<?= e($b['foto']) ?>" alt="<?= e($b['judul']) ?>" loading="lazy"/>
                  </div>
                <?php else: ?>
                  <div class="news-card-placeholder">&#128240;</div>
                <?php endif; ?>
                <div>
                  <h4 class="news-card-title"><?= e($b['judul']) ?></h4>
                  <div style="font-size:.78rem; color:var(--text-light); margin-bottom:.35rem;">&#128197; <?= date('d M Y', strtotime($b['tanggal'])) ?></div>
                  <?php if(!empty($b['isi'])): ?>
                  <p style="font-size:.82rem; color:var(--text-mid); line-height:1.45; margin:0; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;"><?= e(mb_substr($b['isi'],0,140)) ?>...</p>
                  <?php endif; ?>
                </div>
              </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Potensi Desa -->
    <div class="card mt-4 animate-fade-in-up delay-3">
      <div class="card-header">&#127807; Potensi Kelurahan</div>
      <div class="card-body">
        <div class="grid-3">
          <div style="text-align:center;padding:1.25rem;background:var(--bg-section);border-radius:var(--radius-sm);">
            <div style="font-size:2.5rem;margin-bottom:.5rem;">&#127806;</div><h4>Pertanian</h4>
            <p style="font-size:.85rem;">Padi, jagung, dan sayuran sebagai komoditas utama</p>
          </div>
          <div style="text-align:center;padding:1.25rem;background:var(--bg-section);border-radius:var(--radius-sm);">
            <div style="font-size:2.5rem;margin-bottom:.5rem;">&#128031;</div><h4>Perikanan</h4>
            <p style="font-size:.85rem;">Budidaya ikan air tawar dan hasil sungai</p>
          </div>
          <div style="text-align:center;padding:1.25rem;background:var(--bg-section);border-radius:var(--radius-sm);">
            <div style="font-size:2.5rem;margin-bottom:.5rem;">&#127956;&#65039;</div><h4>Wisata Alam</h4>
            <p style="font-size:.85rem;">Potensi wisata alam sungai dan perbukitan</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== FOTO KELURAHAN ===== -->
  <section class="foto-section" id="foto-desa">
    <div class="container">
      <div class="foto-section-header">
        <div><div class="eyebrow">&#128247; Galeri Foto</div><h2>Foto Kelurahan <?= e($desa['nama']) ?></h2></div>
        <?php if (isAdminLoggedIn((int)$desa['id'])): ?>
        <a href="admin.php" class="btn btn-outline btn-sm">&#9881;&#65039; Kelola</a>
        <?php endif; ?>
      </div>
      <?php if (empty($fotos)): ?>
        <div class="foto-empty">
          <div class="foto-empty-icon">&#127966;&#65039;</div>
          <h4>Belum Ada Foto</h4>
          <p>Foto-foto kelurahan akan tampil di sini setelah admin mengunggahnya.</p>
        </div>
      <?php else: ?>
        <?php
        // Siapkan data foto untuk lightbox JS
        $fotoJs = array_map(fn($f) => [
          'src'   => '../../uploads/foto/' . $f['filename'],
          'judul' => $f['judul'] ?: 'Foto Kelurahan ' . $desa['nama'],
        ], $fotos);
        ?>
        <div class="foto-grid" id="fotoGrid">
          <?php foreach($fotos as $idx => $foto): ?>
          <div>
            <div class="foto-frame" onclick="lbOpen(<?= $idx ?>)"
                 title="<?= e($foto['judul'] ?: 'Klik untuk perbesar') ?>">
              <img src="../../uploads/foto/<?= e($foto['filename']) ?>"
                   alt="<?= e($foto['judul'] ?: 'Foto Kelurahan ' . $desa['nama']) ?>"
                   loading="lazy" draggable="false"/>
              <div class="foto-frame-overlay">
                <div class="foto-frame-caption"><?= e($foto['judul'] ?: 'Foto Kelurahan ' . $desa['nama']) ?></div>
              </div>
              <div class="foto-frame-zoom">&#128269;</div>
              <div class="foto-frame-badge"><?= $idx+1 ?>/<?= count($fotos) ?></div>
            </div>
            <?php if ($foto['judul']): ?>
            <div class="foto-frame-label"><?= e($foto['judul']) ?></div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- LIGHTBOX -->
  <div class="foto-lightbox" id="fotoLightbox">
    <button class="lb-close" onclick="lbClose()" title="Tutup">&#215;</button>
    <button class="lb-prev"  onclick="lbMove(-1)" title="Sebelumnya">&#8249;</button>
    <button class="lb-next"  onclick="lbMove(1)"  title="Berikutnya">&#8250;</button>
    <div class="lb-inner">
      <img id="lbImg" src="" alt=""/>
      <div class="lb-caption" id="lbCaption"></div>
      <div class="lb-counter" id="lbCounter"></div>
    </div>
  </div>
  <script>
  var LB_FOTOS = <?= json_encode(array_map(fn($f)=>[
    'src'   => '../../uploads/foto/'.$f['filename'],
    'judul' => $f['judul'] ?: 'Foto Kelurahan '
  ], $fotos ?? [])) ?>;
  var lbIdx = 0;
  function lbOpen(i) {
    lbIdx = i;
    lbShow();
    document.getElementById('fotoLightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function lbClose() {
    document.getElementById('fotoLightbox').classList.remove('open');
    document.body.style.overflow = '';
  }
  function lbMove(dir) {
    lbIdx = (lbIdx + dir + LB_FOTOS.length) % LB_FOTOS.length;
    lbShow();
  }
  function lbShow() {
    var f = LB_FOTOS[lbIdx];
    document.getElementById('lbImg').src = f.src;
    document.getElementById('lbCaption').textContent = f.judul;
    document.getElementById('lbCounter').textContent = (lbIdx+1) + ' / ' + LB_FOTOS.length;
  }
  // Klik luar gambar = tutup
  document.getElementById('fotoLightbox').addEventListener('click', function(e) {
    if (e.target === this) lbClose();
  });
  // Keyboard navigation
  document.addEventListener('keydown', function(e) {
    if (!document.getElementById('fotoLightbox').classList.contains('open')) return;
    if (e.key === 'ArrowLeft')  lbMove(-1);
    if (e.key === 'ArrowRight') lbMove(1);
    if (e.key === 'Escape')     lbClose();
  });
  </script>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-logo"><?= e($desa['emoji']) ?></div>
          <h4>Kelurahan <?= e($desa['nama']) ?></h4>
          <p>Kecamatan Muaradua, Kabupaten OKU Selatan, Sumatera Selatan</p>
        </div>
        <div>
          <h4>Navigasi</h4>
          <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="data.php">Data Kelurahan</a></li>
            <li><a href="infografis.php">Infografis</a></li>
            <li><a href="#foto-desa">Foto Kelurahan</a></li>
            <li><a href="login.php">Admin Login</a></li>
          </ul>
        </div>
        <div>
          <h4>Kecamatan</h4>
          <ul><li><a href="/muaradua-web/">&#8592; Kecamatan Muaradua</a></li></ul>
        </div>
      </div>
      <div class="footer-bottom"><p>&copy; <?= date('Y') ?> Kelurahan <?= e($desa['nama']) ?> &#183; Kecamatan Muaradua</p></div>
    </div>
  </footer>

  <script src="../../js/main.js"></script>
  <script>
    // ===== FOTO CAROUSEL DRAG =====
    (function(){
      const carousel = document.getElementById('fotoCarousel');
      if (!carousel) return;

      let isDown = false, startX, scrollLeft;

      carousel.addEventListener('mousedown', e => {
        isDown = true;
        carousel.classList.add('grabbing');
        startX = e.pageX - carousel.offsetLeft;
        scrollLeft = carousel.scrollLeft;
      });
      carousel.addEventListener('mouseleave', () => { isDown = false; carousel.classList.remove('grabbing'); });
      carousel.addEventListener('mouseup', () => { isDown = false; carousel.classList.remove('grabbing'); });
      carousel.addEventListener('mousemove', e => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - carousel.offsetLeft;
        const walk = (x - startX) * 1.5;
        carousel.scrollLeft = scrollLeft - walk;
      });

      // Touch support
      let touchStartX = 0, touchScrollLeft = 0;
      carousel.addEventListener('touchstart', e => {
        touchStartX = e.touches[0].pageX;
        touchScrollLeft = carousel.scrollLeft;
      }, {passive:true});
      carousel.addEventListener('touchmove', e => {
        const dx = touchStartX - e.touches[0].pageX;
        carousel.scrollLeft = touchScrollLeft + dx;
      }, {passive:true});

      // Nav buttons
      const slideWidth = () => {
        const slide = carousel.querySelector('.foto-slide');
        return slide ? slide.offsetWidth + 16 : 320;
      };
      const prev = document.getElementById('fotoPrev');
      const next = document.getElementById('fotoNext');
      if (prev) prev.addEventListener('click', () => {
        carousel.style.scrollBehavior = 'smooth';
        carousel.scrollLeft -= slideWidth() * 2;
      });
      if (next) next.addEventListener('click', () => {
        carousel.style.scrollBehavior = 'smooth';
        carousel.scrollLeft += slideWidth() * 2;
      });
    })();
  </script>
</body>
</html>
