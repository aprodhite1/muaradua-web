<?php
/**
 * kuesioner-lingkungan.php &#8212; Halaman publik data lingkungan per desa
 * URL: /muaradua-web/muaradua/[desa]/kuesioner-lingkungan.php?tahun=2025&no=1
 */
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$slug = getSlugFromPath();
$desa = getDesaBySlug($pdo, $slug);
if (!$desa) { http_response_code(404); die('<h2>Desa tidak ditemukan.</h2>'); }

$soalL = require '../../config/kuesioner_lingkungan.php';
$tahun = intval($_GET['tahun'] ?? date('Y'));
$noAk  = max(1, intval($_GET['no'] ?? 1));

// Daftar lingkungan yang sudah selesai di tahun ini
$stList = $pdo->prepare("SELECT no_lingkungan, nama_lingkungan, status FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=? AND status='selesai' ORDER BY no_lingkungan");
$stList->execute([$desa['id'], $tahun]);
$lingList = $stList->fetchAll();

// Cek apakah ada data lingkungan (selesai) untuk tahun ini
$stTahunList = $pdo->prepare("SELECT DISTINCT tahun FROM kuesioner_lingkungan WHERE desa_id=? AND status='selesai' ORDER BY tahun DESC");
$stTahunList->execute([$desa['id']]);
$tahunList = $stTahunList->fetchAll(PDO::FETCH_COLUMN);

// Ambil data lingkungan aktif
$stH = $pdo->prepare("SELECT * FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=? AND no_lingkungan=? AND status='selesai' LIMIT 1");
$stH->execute([$desa['id'], $tahun, $noAk]);
$lHdr = $stH->fetch() ?: null;

$nilaiL = [];
if ($lHdr) {
    $stV = $pdo->prepare("SELECT kode, nilai FROM kuesioner_lingkungan_nilai WHERE lingkungan_id=?");
    $stV->execute([$lHdr['id']]);
    foreach ($stV->fetchAll() as $r) $nilaiL[$r['kode']] = $r['nilai'];
}

$namaLing = $lHdr['nama_lingkungan'] ?? ('Lingkungan ' . $noAk);

// Ikon per blok
$ikonBlok = [
    'BLOK I &#8212; KETERANGAN TEMPAT'  => '&#128204;',
    'BLOK II &#8212; KETERANGAN PETUGAS'=> '&#128100;',
    'BLOK III &#8212; KEPENDUDUKAN'     => '&#128101;',
    'BLOK IV &#8212; TEMPAT IBADAH DAN PENYANDANG DISABILITAS' => '&#128332;',
    'BLOK V &#8212; OLAHRAGA DAN HIBURAN' => '&#9917;',
    'BLOK VI &#8212; KONDISI JALAN DAN DRAINASE' => '&#128739;&#65039;',
];
// Nama blok di config sudah memakai karakter asli (—), samakan kuncinya.
$ikonBlok = array_combine(
    array_map(fn($k) => html_entity_decode($k, ENT_QUOTES | ENT_HTML5, 'UTF-8'), array_keys($ikonBlok)),
    $ikonBlok
);

function fmtLVal($val, $tipe) {
    if ($val === null || $val === '') return null;
    if ($tipe === 'number') return number_format((float)$val, 0, ',', '.');
    if ($tipe === 'checkbox_group') {
        $arr = json_decode($val, true);
        if (is_array($arr) && count($arr)) return implode(', ', $arr);
        return null;
    }
    return htmlspecialchars($val, ENT_QUOTES);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Data Lingkungan &#8211; <?= e($desa['nama']) ?></title>
  <link rel="stylesheet" href="../../css/style.css"/>
  <style>
    .ling-body { max-width:960px;margin:1.5rem auto 0;padding:0 16px; }
    .ling-filter { background:#fff;border:1px solid var(--line);border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.25rem;display:grid;gap:.75rem; }
    .ling-filter-row { display:flex;flex-wrap:wrap;align-items:center;gap:.45rem; }
    .ling-filter-label { font-size:.8rem;font-weight:700;color:var(--ink-soft);min-width:90px; }
    .ling-chip { padding:.35rem .85rem;border-radius:999px;font-size:.84rem;font-weight:600;border:1.5px solid var(--line);color:var(--ink-soft);background:#fff;transition:border-color .15s,color .15s; }
    .ling-chip:hover { border-color:var(--navy);color:var(--navy); }
    .ling-chip.active { background:var(--navy);border-color:var(--navy);color:#fff; }
    .ling-info { background:#fff;border:1px solid var(--line);border-left:4px solid var(--orange);border-radius:12px;padding:1.1rem 1.35rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:1rem;flex-wrap:wrap; }
    .ling-info-title { font-size:1.15rem;font-weight:800;color:var(--ink); }
    .ling-info-sub { font-size:.86rem;color:var(--ink-soft); }
    .ling-info-actions { margin-left:auto;display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .ling-blok { background:#fff;border:1px solid var(--line);border-radius:12px;margin-bottom:1.25rem;overflow:hidden; }
    .ling-blok-head { background:var(--navy-deep);color:#fff;padding:.75rem 1.2rem;font-size:.95rem;font-weight:700;display:flex;align-items:center;gap:.6rem; }
    .ling-subsec { background:#EEF3FA;color:var(--navy);padding:.4rem 1rem;font-size:.82rem;font-weight:700;border-left:4px solid var(--navy);margin:.5rem 0 0; }
    .ling-tbl { width:100%;border-collapse:collapse;font-size:.875rem; }
    .ling-tbl td { padding:.55rem 1rem;border-bottom:1px solid #f1f5f9;vertical-align:top; }
    .ling-tbl tr:last-child td { border-bottom:none; }
    .ling-tbl .td-label { color:#374151;width:52%;font-weight:500; }
    .ling-tbl .td-sep { width:4%;color:#9ca3af;text-align:center; }
    .ling-tbl .td-val { color:#111827;font-weight:600; }
    .ling-empty { text-align:center;padding:3rem;color:#9ca3af; }
    .badge-cond { display:inline-block;background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;border-radius:6px;padding:.1rem .5rem;font-size:.78rem; }
    .badge-cond.tidak { background:#fef2f2;color:#dc2626;border-color:#fecaca; }
    @media(max-width:600px) { .ling-tbl .td-label { width:60%; } }
  </style>
</head>
<body>
<?php $currentPage = 'lingkungan'; require '_navbar.php'; ?>

<?php pageHero([
  'crumb' => 'Data Lingkungan',
  'title' => 'Data potensi tingkat lingkungan',
  'lead'  => 'Hasil pendataan setiap lingkungan di Kelurahan ' . $desa['nama'] . ', tahun ' . $tahun . '.',
]); ?>

<div class="ling-body">

  <?php if ($tahunList || $lingList): ?>
  <div class="ling-filter">
    <?php if ($tahunList): ?>
    <div class="ling-filter-row">
      <span class="ling-filter-label">Tahun</span>
      <?php foreach ($tahunList as $th): ?>
      <a href="?tahun=<?=$th?>&no=1" class="ling-chip <?= $th==$tahun?'active':'' ?>"><?= $th ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ($lingList): ?>
    <div class="ling-filter-row">
      <span class="ling-filter-label">Lingkungan</span>
      <?php foreach ($lingList as $ll): ?>
      <?php $nm = $ll['nama_lingkungan'] ?: 'Lingkungan '.$ll['no_lingkungan']; ?>
      <a href="?tahun=<?=$tahun?>&no=<?=$ll['no_lingkungan']?>"
         class="ling-chip <?= $ll['no_lingkungan']==$noAk?'active':'' ?>"><?= htmlspecialchars($nm) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

<?php if (!$lHdr): ?>
  <div class="ling-empty">
    <div style="font-size:3rem;margin-bottom:1rem;">&#128237;</div>
    <h3 style="color:#374151;">Data Belum Tersedia</h3>
    <p>Data lingkungan untuk tahun <?= $tahun ?> belum diinput atau belum diselesaikan.</p>
  </div>
<?php else: ?>

  <!-- Info header -->
  <div class="ling-info">
    <div>
      <div class="ling-info-title"><?= htmlspecialchars($namaLing) ?></div>
      <div class="ling-info-sub">Tahun <?= $tahun ?>, Kelurahan <?= e($desa['nama']) ?></div>
    </div>
    <div class="ling-info-actions">
      <span class="status-badge">Data final</span>
      <a href="../../api/download_kuesioner.php?desa_id=<?=(int)$desa['id']?>&tahun=<?=$tahun?>&no=<?=$noAk?>&format=ling_excel"
         class="doc-btn doc-btn--excel" title="Unduh sebagai Excel (CSV)">Unduh Excel</a>
      <a href="../../api/download_kuesioner.php?desa_id=<?=(int)$desa['id']?>&tahun=<?=$tahun?>&no=<?=$noAk?>&format=ling_pdf"
         target="_blank" class="doc-btn doc-btn--pdf" title="Buka versi cetak / PDF">Unduh PDF</a>
    </div>
  </div>

  <?php
  // Render blok-blok data
  foreach ($soalL as $bagian => $pertanyaan):
    // Cek apakah ada nilai terisi di blok ini (skip Blok I keterangan tempat jika mau ditampilkan)
    $ikon = $ikonBlok[$bagian] ?? '&#128203;';
  ?>
  <div class="ling-blok">
    <div class="ling-blok-head">
      <span><?= $ikon ?></span>
      <span><?= htmlspecialchars($bagian) ?></span>
    </div>
    <table class="ling-tbl">
    <?php
    $noQ = 1;
    foreach ($pertanyaan as $p):
      $k    = $p['kode'];
      $tipe = $p['tipe'];
      $isRO = !empty($p['readonly']);
      $val  = $nilaiL[$k] ?? ($isRO ? ($p['default'] ?? null) : null);
      $disp = fmtLVal($val, $tipe);
      $cond = $p['conditional'] ?? null;
      // Jangan tampilkan field conditional jika induk-nya tidak memenuhi syarat
      if ($cond) {
        [$condKey, $condVal] = explode(':', $cond, 2);
        if (($nilaiL[$condKey] ?? '') !== $condVal) continue;
      }
      // Sub-section header
      if (!empty($p['sub'])): ?>
    </table>
    <div class="ling-subsec"><?= htmlspecialchars($p['sub']) ?></div>
    <table class="ling-tbl">
    <?php endif; ?>
      <tr>
        <td class="td-label"><?= $noQ++ ?>. <?= htmlspecialchars($p['label']) ?></td>
        <td class="td-sep">:</td>
        <td class="td-val">
          <?php if ($disp === null): ?>
            <span style="color:#9ca3af;font-weight:400;font-style:italic;">&#8212;</span>
          <?php elseif ($tipe === 'yesno'): ?>
            <span class="badge-cond <?= $disp==='Tidak'?'tidak':'' ?>"><?= $disp ?></span>
          <?php elseif ($tipe === 'checkbox_group'): ?>
            <?php
            $arr = json_decode($val, true);
            if (is_array($arr) && count($arr)) {
              foreach ($arr as $cb) {
                echo '<span style="display:inline-block;background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;border-radius:6px;padding:.1rem .5rem;font-size:.78rem;margin:.15rem .2rem 0 0;">'.htmlspecialchars($cb).'</span>';
              }
            } else {
              echo '<span style="color:#9ca3af;font-weight:400;font-style:italic;">&#8212;</span>';
            }
            ?>
          <?php else: ?>
            <?= $disp ?>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </table>
  </div>
  <?php endforeach; ?>

<?php endif; ?>
</div><!-- .ling-body -->

<?php require '_footer.php'; ?>
</body>
</html>
