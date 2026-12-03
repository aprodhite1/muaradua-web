<?php
require_once 'config/db.php';
require_once 'config/helpers.php';
$soal   = require 'config/kuesioner_soal.php';
$tahunQ = intval($_GET['tahun'] ?? date('Y'));
$bagianQ = trim($_GET['bagian'] ?? array_key_first($soal));
if (!isset($soal[$bagianQ])) $bagianQ = array_key_first($soal);

// Daftar tahun tersedia
$stT = $pdo->query("SELECT DISTINCT tahun FROM kuesioner WHERE status='selesai' ORDER BY tahun DESC");
$tahunList = $stT->fetchAll(PDO::FETCH_COLUMN);

// Semua desa yang punya kuesioner tahun ini
$stD = $pdo->prepare("
  SELECT k.id AS kues_id, d.nama AS nama_desa, d.slug, k.updated_at
  FROM kuesioner k JOIN desa d ON d.id=k.desa_id
  WHERE k.tahun=? AND k.status='selesai' ORDER BY d.nama
");
$stD->execute([$tahunQ]);
$desas = $stD->fetchAll();

// Kumpulkan nilai semua desa
$allNilai = [];
foreach ($desas as $d) {
    $stN = $pdo->prepare("SELECT kode, nilai FROM kuesioner_nilai WHERE kuesioner_id=?");
    $stN->execute([$d['kues_id']]);
    $allNilai[$d['slug']] = [];
    foreach ($stN->fetchAll() as $r) $allNilai[$d['slug']][$r['kode']] = $r['nilai'];
}

// Hitung rekap untuk bagian aktif (jumlah angka, modus untuk select/text)
$rekapSoal = $soal[$bagianQ];
$rekapTotal = [];
$rekapPerDesa = [];
foreach ($desas as $d) {
    $row = [];
    foreach ($rekapSoal as $p) {
        $v = $allNilai[$d['slug']][$p['kode']] ?? null;
        $row[$p['kode']] = $v;
        if ($p['tipe'] === 'number' && is_numeric($v)) {
            $rekapTotal[$p['kode']] = ($rekapTotal[$p['kode']] ?? 0) + (float)$v;
        }
    }
    $rekapPerDesa[] = ['nama' => $d['nama_desa'], 'slug' => $d['slug'], 'nilai' => $row];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Rekap Kuesioner <?= $tahunQ ?> — Kecamatan Muaradua</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="css/style.css"/>
  <style>
    body { font-family: var(--font); }
    .rk-wrap  { max-width: 1200px; margin: 1.5rem auto 0; padding: 0 16px; }
    .rk-header{ 
      background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%); 
      color: #fff; 
      border-radius: var(--radius-md); 
      padding: 2.25rem 2.5rem; 
      margin-bottom: 2rem;
      box-shadow: var(--shadow-sm);
    }
    .rk-header h1 { margin: 0 0 0.5rem; font-size: 1.8rem; font-weight: 800; color: #fff; letter-spacing: -0.025em; }
    .rk-header p  { margin: 0; opacity: 0.9; font-size: 0.95rem; }
    .rk-ctrl  { display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; margin-bottom: 1.5rem; }
    .rk-ytab  { 
      padding: 0.5rem 1.25rem; 
      border-radius: 99px; 
      font-size: 0.85rem; 
      font-weight: 600;
      text-decoration: none; 
      border: 1px solid var(--border); 
      color: var(--text-mid); 
      background: var(--white); 
      transition: var(--transition); 
      box-shadow: var(--shadow-sm);
    }
    .rk-ytab:hover { border-color: var(--primary); color: var(--primary); }
    .rk-ytab.active { background: var(--primary); color: var(--white); border-color: var(--primary); }
    .rk-layout { display: grid; grid-template-columns: 240px 1fr; gap: 2rem; }
    .rk-nav   { 
      background: var(--white); 
      border-radius: var(--radius-md); 
      padding: 1.25rem 1rem; 
      box-shadow: var(--shadow-sm); 
      border: 1px solid rgba(15, 23, 42, 0.05);
      height: fit-content; 
    }
    .rk-nav-title { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: var(--text-light); padding: 0.5rem 0.75rem 0.35rem; letter-spacing: 0.08em; }
    .rk-nav a { 
      display: block; 
      padding: 0.65rem 0.85rem; 
      border-radius: var(--radius-sm); 
      font-size: 0.85rem; 
      color: var(--text-mid);
      font-weight: 500;
      text-decoration: none; 
      border-left: 3px solid transparent; 
      transition: var(--transition); 
    }
    .rk-nav a:hover { background: var(--bg-section); color: var(--primary); }
    .rk-nav a.active { background: rgba(29, 78, 137, 0.08); color: var(--primary); border-left-color: var(--primary); font-weight: 700; }
    .rk-content { 
      background: var(--white); 
      border-radius: var(--radius-md); 
      box-shadow: var(--shadow-sm); 
      border: 1px solid rgba(15, 23, 42, 0.05);
      overflow: auto; 
    }
    .rk-sec-head { background: var(--primary-dark); color: #fff; padding: 1rem 1.5rem; font-weight: 700; font-size: 1.1rem; letter-spacing: -0.015em; }
    .rk-tbl { width: 100%; border-collapse: collapse; font-size: 0.85rem; min-width: 700px; }
    .rk-tbl th { background: var(--bg-section); color: var(--text-dark); padding: 0.85rem 1rem; text-align: left; white-space: nowrap; font-weight: 700; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; border-bottom: 1.5px solid var(--border); }
    .rk-tbl th.num { text-align: right; }
    .rk-tbl td { padding: 0.85rem 1rem; border-bottom: 1px solid rgba(15, 23, 42, 0.04); vertical-align: middle; color: var(--text-mid); }
    .rk-tbl tr:nth-child(even) td { background: rgba(15, 23, 42, 0.01); }
    .rk-tbl td.num { text-align: right; font-weight: 600; font-variant-numeric: tabular-nums; }
    .rk-tbl tr:hover td { background: var(--bg-section); color: var(--text-dark); }
    .rk-tbl tr.total-row td { background: var(--primary-dark) !important; color: #fff; font-weight: 700; }
    .rk-tbl tr.total-row:hover td { background: var(--primary-dark) !important; color: #fff; }
    .rk-empty { text-align: center; padding: 4rem 2rem; color: var(--text-light); font-size: 0.95rem; }
    .rk-chip  { display: inline-block; background: rgba(29, 78, 137, 0.08); color: var(--primary); padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.75rem; font-weight: 600; }
    @media(max-width:700px){.rk-layout{grid-template-columns:1fr;}.rk-nav{display:none;}}
  </style>
</head>
<body>
<?php $kecPage = 'rekap'; require '_kec_header.php'; ?>

<section class="page-hero page-hero--page" style="background-image:url('css/header_landscape.jpg')">
  <div class="container page-hero-inner">
    <nav class="page-hero-crumbs" aria-label="Breadcrumb">
      <a href="index.php">Kecamatan Muaradua</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">Rekap Kuesioner</span>
    </nav>
    <h1>Rekap kuesioner kelurahan, tahun <?= $tahunQ ?></h1>
    <p class="page-hero-lead">Hasil pendataan seluruh kelurahan di Kecamatan Muaradua dalam satu tabel.</p>
  </div>
  <svg class="page-hero-terrace" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
    <path class="terrace-back"  d="M0,30 C140,22 240,10 380,12 S600,30 720,24 S940,6 1080,8 S1300,22 1440,14 L1440,80 L0,80 Z"/>
    <path class="terrace-front" d="M0,50 C120,42 200,32 320,32 S520,46 640,42 S860,24 980,26 S1220,42 1440,32 L1440,80 L0,80 Z"/>
  </svg>
</section>

<div class="rk-wrap">

  <div class="rk-ctrl">
    <strong style="font-size:.9rem;">Tahun:</strong>
    <?php foreach ($tahunList as $t): ?>
    <a class="rk-ytab <?= $t==$tahunQ?'active':'' ?>"
       href="?tahun=<?=$t?>&bagian=<?=urlencode($bagianQ)?>"><?= $t ?></a>
    <?php endforeach; ?>
    <?php if(!$tahunList): ?>
    <span style="color:#aaa;font-size:.85rem;">Belum ada data kuesioner yang diselesaikan.</span>
    <?php endif; ?>
    <span class="rk-chip" style="margin-left:auto;"><?= count($desas) ?> kelurahan melaporkan</span>
  </div>

  <?php if (!$desas): ?>
  <div class="card"><div class="rk-empty">
    <div style="font-size:3rem;">📋</div>
    <p>Belum ada data kuesioner yang diselesaikan untuk tahun <strong><?= $tahunQ ?></strong>.</p>
  </div></div>
  <?php else: ?>
  <div class="rk-layout">
    <!-- Nav -->
    <div class="rk-nav">
      <div class="rk-nav-title">Kategori</div>
      <?php foreach (array_keys($soal) as $bg): ?>
      <a href="?tahun=<?=$tahunQ?>&bagian=<?=urlencode($bg)?>"
         class="<?= $bg===$bagianQ?'active':'' ?>"><?= htmlspecialchars($bg) ?></a>
      <?php endforeach; ?>
    </div>

    <!-- Tabel rekap -->
    <div class="rk-content">
      <div class="rk-sec-head">
        <?= htmlspecialchars($bagianQ) ?> — Tahun <?= $tahunQ ?>
      </div>
      <div style="overflow-x:auto;">
      <table class="rk-tbl">
        <thead>
        <tr>
          <th>No</th>
          <th>Pertanyaan</th>
          <?php foreach ($rekapPerDesa as $d): ?>
          <th class="num" title="<?= htmlspecialchars($d['nama']) ?>">
            <?= htmlspecialchars(substr($d['nama'], 0, 12)) ?><?= strlen($d['nama'])>12?'…':'' ?>
          </th>
          <?php endforeach; ?>
          <th class="num" style="background:#145A86;">TOTAL</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rekapSoal as $i => $p):
          $isNum = $p['tipe'] === 'number';
          $total = $rekapTotal[$p['kode']] ?? null;
        ?>
        <tr>
          <td style="color:#888;text-align:center;"><?= $i+1 ?></td>
          <td><?= htmlspecialchars($p['label']) ?></td>
          <?php foreach ($rekapPerDesa as $d):
            $v = $d['nilai'][$p['kode']] ?? null;
            $tampil = '—';
            if ($v !== null && $v !== '') {
              $tampil = $isNum ? number_format((float)$v,0,',','.') : htmlspecialchars($v,ENT_QUOTES);
            }
          ?>
          <td class="<?= $isNum?'num':'' ?>">
            <?php if ($d['nilai'][$p['kode']] !== null && $d['nilai'][$p['kode']] !== ''): ?>
            <a href="muaradua/<?= e($d['slug']) ?>/kuesioner.php?tahun=<?=$tahunQ?>&bagian=<?=urlencode($bagianQ)?>"
               style="color:inherit;text-decoration:none;" title="Lihat detail <?= htmlspecialchars($d['nama']) ?>">
              <?= $tampil ?>
            </a>
            <?php else: echo '<span style="color:#ddd">—</span>'; endif; ?>
          </td>
          <?php endforeach; ?>
          <td class="num" style="background:#e8f4ff;color:#0F2944;">
            <?php if($isNum && $total !== null): echo number_format($total,0,',','.'); else: echo '—'; endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <!-- Baris total khusus angka -->
        <tr class="total-row">
          <td colspan="2" style="text-align:right;">JUMLAH TOTAL KECAMATAN:</td>
          <?php foreach ($rekapPerDesa as $d): ?>
          <td class="num">—</td>
          <?php endforeach; ?>
          <td class="num">✔</td>
        </tr>
      </table>
      </div>

      <div style="padding:.75rem 1.25rem;font-size:.78rem;color:#888;border-top:1px solid #eee;">
        Data bersumber dari kuesioner berstatus selesai yang diisi admin setiap kelurahan.
        Klik sebuah nilai untuk membuka profil kelurahan tersebut.
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php require '_kec_footer.php'; ?>
</body>
</html>
