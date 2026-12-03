<?php
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$slug = getSlugFromPath();
$desa = getDesaBySlug($pdo, $slug);
if (!$desa) { http_response_code(404); die('<h2>Desa tidak ditemukan.</h2>'); }

$id = (int)($_GET['id'] ?? 0);

// Ambil data berita yang dipilih
$stmt = $pdo->prepare("SELECT * FROM berita WHERE id = ? AND desa_id = ? LIMIT 1");
$stmt->execute([$id, $desa['id']]);
$berita = $stmt->fetch();

// Ambil saran berita lainnya (selain berita yang sedang dibuka)
$stmt_lain = $pdo->prepare("SELECT id, judul, tanggal, foto, isi FROM berita WHERE desa_id = ? AND id != ? ORDER BY tanggal DESC, id DESC LIMIT 6");
$stmt_lain->execute([$desa['id'], $id]);
$beritaLain = $stmt_lain->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title><?= $berita ? e($berita['judul']) : 'Berita Tidak Ditemukan' ?> &#8211; Kelurahan <?= e($desa['nama']) ?></title>
  <meta name="description" content="<?= $berita ? e(mb_substr($berita['isi'] ?? '', 0, 150)) : 'Berita Kelurahan Kisau' ?>"/>
  <link rel="stylesheet" href="../../css/style.css"/>
  <style>
    .page-berita { background: var(--bg-light, #F7F8FC); min-height: 100vh; }
    .berita-hero {
      background: linear-gradient(135deg, var(--primary, #1E3A5F) 0%, #2D5F8A 100%);
      color: #fff; padding: 2.5rem 0 2rem;
    }
    .berita-hero .badge-pill {
      display: inline-block; background: rgba(255,255,255,0.18);
      color: #fff; font-size: .78rem; font-weight: 600;
      padding: .3rem .9rem; border-radius: 99px; letter-spacing:.05em;
      margin-bottom: .75rem;
    }
    .berita-hero h1 { font-size: 1.8rem; font-weight: 800; margin: 0 0 .4rem; color:#fff; line-height: 1.3; }
    .berita-hero .meta { font-size: .85rem; opacity: .85; display:flex; gap:1.25rem; align-items:center; flex-wrap:wrap; margin-top:.5rem; }

    .berita-grid { display: grid; grid-template-columns: 2.3fr 1fr; gap: 1.75rem; padding: 2rem 0 3rem; }
    @media (max-width: 868px) { .berita-grid { grid-template-columns: 1fr; } }

    .article-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,.06); padding: 1.75rem; }
    .article-img-wrap { width: 100%; max-height: 420px; border-radius: 10px; overflow: hidden; margin-bottom: 1.5rem; border: 1px solid var(--border); }
    .article-img-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; }

    .article-body { font-size: 1rem; line-height: 1.75; color: var(--text-dark, #1F2937); white-space: pre-line; }

    /* SIDEBAR SARAN BERITA */
    .sidebar-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,.06); overflow: hidden; position: sticky; top: 90px; }
    .sidebar-head { background: var(--bg-section, #F9FAFB); padding: 1rem 1.25rem; font-weight: 700; font-size: .95rem; border-bottom: 1px solid var(--border, #E5E7EB); color: var(--primary, #1E3A5F); }
    .sidebar-body { padding: 1rem; display: flex; flex-direction: column; gap: 1rem; }

    .saran-item {
      display: grid;
      grid-template-columns: 1fr 2fr;
      gap: .85rem;
      text-decoration: none;
      color: inherit;
      transition: transform .15s ease;
      padding-bottom: .85rem;
      border-bottom: 1px solid var(--border, #E5E7EB);
      align-items: center;
    }
    .saran-item:last-child { border-bottom: none; padding-bottom: 0; }
    .saran-item:hover { transform: translateX(3px); }
    .saran-thumb {
      width: 100%;
      aspect-ratio: 16 / 11;
      border-radius: 8px;
      overflow: hidden;
      background: linear-gradient(135deg, #1E3A5F, #2D5F8A);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 1.2rem;
      border: 1px solid var(--border, #E5E7EB);
    }
    .saran-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .saran-info { min-width: 0; }
    .saran-title { font-size: .85rem; font-weight: 700; color: var(--text-dark, #1F2937); line-height: 1.35; margin-bottom: .25rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .saran-item:hover .saran-title { color: var(--primary, #1E3A5F); }
    .saran-date { font-size: .75rem; color: var(--text-light, #9CA3AF); }
  </style>
</head>
<body class="page-berita">

  <!-- NAVBAR -->
  <?php $currentPage = 'berita'; require '_navbar.php'; ?>

  <?php if (!$berita): ?>
  <div class="container" style="padding: 4rem 1rem; text-align: center;">
    <div class="card" style="max-width: 500px; margin: 0 auto; padding: 2.5rem;">
      <div style="font-size: 3rem; margin-bottom: 1rem;">&#128240;</div>
      <h3>Berita Tidak Ditemukan</h3>
      <p style="color: var(--text-light); margin-bottom: 1.5rem;">Berita yang Anda cari tidak tersedia atau telah dihapus.</p>
      <a href="index.php" class="btn">&#8592; Kembali ke Beranda</a>
    </div>
  </div>
  <?php else: ?>

  <!-- HERO BERITA -->
  <section class="berita-hero">
    <div class="container">
      <div class="badge-pill">&#128240; Berita Kelurahan</div>
      <h1><?= e($berita['judul']) ?></h1>
      <div class="meta">
        <span>&#128197; <?= date('d F Y', strtotime($berita['tanggal'])) ?></span>
        <span>&#127963;&#65039; Kelurahan <?= e($desa['nama']) ?></span>
      </div>
    </div>
  </section>

  <!-- KONTEN UTAMA & SIDEBAR -->
  <div class="container">
    <div class="berita-grid">

      <!-- ISI BERITA (KIRI) -->
      <main>
        <article class="article-card">
          <?php if (!empty($berita['foto'])): ?>
          <div class="article-img-wrap">
            <img src="../../uploads/berita/<?= e($berita['foto']) ?>" alt="<?= e($berita['judul']) ?>"/>
          </div>
          <?php endif; ?>

          <div class="article-body">
            <?= nl2br(e($berita['isi'])) ?>
          </div>

          <div style="margin-top: 2rem; padding-top: 1.25rem; border-top: 1px solid var(--border); display: flex; gap: 1rem;">
            <a href="index.php" class="btn btn-outline">&#8592; Kembali ke Beranda</a>
          </div>
        </article>
      </main>

      <!-- SARAN BERITA LAINNYA (KANAN) -->
      <aside>
        <div class="sidebar-card">
          <div class="sidebar-head">&#128240; Berita Lainnya</div>
          <div class="sidebar-body">
            <?php if (empty($beritaLain)): ?>
              <p style="font-size: .85rem; color: var(--text-light); text-align: center; padding: 1rem 0;">Belum ada berita lainnya.</p>
            <?php else: foreach ($beritaLain as $item): ?>
              <a href="detail_berita.php?id=<?= (int)$item['id'] ?>" class="saran-item">
                <div class="saran-thumb">
                  <?php if (!empty($item['foto'])): ?>
                    <img src="../../uploads/berita/<?= e($item['foto']) ?>" alt="<?= e($item['judul']) ?>"/>
                  <?php else: ?>
                    &#128240;
                  <?php endif; ?>
                </div>
                <div class="saran-info">
                  <div class="saran-title"><?= e($item['judul']) ?></div>
                  <div class="saran-date">&#128197; <?= date('d M Y', strtotime($item['tanggal'])) ?></div>
                </div>
              </a>
            <?php endforeach; endif; ?>
          </div>
        </div>
      </aside>

    </div><!-- /.berita-grid -->
  </div><!-- /.container -->

  <?php endif; ?>

  <footer class="footer">
    <div class="container">
      <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Desa <?= e($desa['nama']) ?> &#183; Kecamatan Muaradua</p>
      </div>
    </div>
  </footer>

</body>
</html>
