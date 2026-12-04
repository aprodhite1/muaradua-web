<?php
/**
 * data.php — Ringkasan data kelurahan.
 * Sumber utama: kuesioner lingkungan (hanya yang berstatus 'selesai') dan
 * kuesioner Profil Kelurahan, ditambah tabel data yang dibuat admin.
 */
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$slug = getSlugFromPath();
$desa = getDesaBySlug($pdo, $slug);
if (!$desa) { http_response_code(404); die('<h2>Desa tidak ditemukan.</h2>'); }

function katSlug(string $kat): string {
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($kat)), '-');
}

// ── Label pertanyaan dari konfigurasi kuesioner ─────────────────────────────
$soalL = require '../../config/kuesioner_lingkungan.php';
$soalP = require '../../config/kuesioner_soal.php';
$lbl = [];
foreach ([$soalL, $soalP] as $soal) {
    foreach ($soal as $items) foreach ($items as $it) $lbl[$it['kode']] = $it['label'];
}
$lbl['bl3_lainnya_kerja'] = 'Lainnya';

// ── Tahun: yang punya data lingkungan final, default yang terbaru ──────────
$st = $pdo->prepare("SELECT DISTINCT tahun FROM kuesioner_lingkungan WHERE desa_id=? AND status='selesai'
                     UNION SELECT DISTINCT tahun FROM kuesioner WHERE desa_id=? AND status='selesai'
                     ORDER BY tahun DESC");
$st->execute([$desa['id'], $desa['id']]);
$tahunList = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
$tahun = (int)($_GET['tahun'] ?? 0);
if (!in_array($tahun, $tahunList, true)) $tahun = $tahunList[0] ?? (int)date('Y');

// ── Lingkungan final + nilainya ─────────────────────────────────────────────
$st = $pdo->prepare("SELECT id, no_lingkungan, nama_lingkungan FROM kuesioner_lingkungan
                     WHERE desa_id=? AND tahun=? AND status='selesai' ORDER BY no_lingkungan");
$st->execute([$desa['id'], $tahun]);
$ling = [];
foreach ($st->fetchAll() as $r) {
    $ling[(int)$r['id']] = ['no' => (int)$r['no_lingkungan'],
                            'nama' => trim($r['nama_lingkungan'] ?? '') ?: 'Lingkungan ' . $r['no_lingkungan'],
                            'v' => []];
}
if ($ling) {
    $in = implode(',', array_keys($ling));   // id integer dari database
    foreach ($pdo->query("SELECT lingkungan_id, kode, nilai FROM kuesioner_lingkungan_nilai WHERE lingkungan_id IN ($in)") as $r) {
        $ling[(int)$r['lingkungan_id']]['v'][$r['kode']] = $r['nilai'];
    }
}
$st = $pdo->prepare("SELECT COUNT(*) FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=?");
$st->execute([$desa['id'], $tahun]);
$lingTerdaftar = (int)$st->fetchColumn();
$lingFinal = count($ling);

/** Angka dari jawaban; teks/kosong dihitung 0. */
function n($v): int { return is_numeric($v) ? (int)round((float)$v) : 0; }
/** Jawaban dianggap terisi bila bukan null/kosong ("0" tetap terisi). */
function ada($v): bool { return $v !== null && $v !== ''; }

function jumlahKode(array $ling, array $kodes): array {
    $tot = array_fill_keys($kodes, 0);
    foreach ($ling as $l) foreach ($kodes as $k) $tot[$k] += n($l['v'][$k] ?? null);
    return $tot;
}

$kodePekerjaan = ['bl3_asn','bl3_tni_polri','bl3_wiraswasta','bl3_paramedis','bl3_petani','bl3_pensiunan',
                  'bl3_pekerja_lepas','bl3_nelayan','bl3_pedagang','bl3_swasta','bl3_guru_honor',
                  'bl3_pppk_teknis','bl3_lainnya_kerja'];
$kodeAgama   = ['bl3_islam','bl3_kristen','bl3_katolik','bl3_hindu','bl3_budha','bl3_agama_lain'];
$kodeListrik = ['bl3_listrik_pln','bl3_listrik_nonpln','bl3_non_listrik'];
$kodeIbadah  = ['bl4_mesjid','bl4_mushola','bl4_gereja_kris','bl4_gereja_kat','bl4_pura','bl4_wihara','bl4_kelenteng','bl4_ibadah_lain'];
$kodeOR      = ['bl5_sepakbola','bl5_voli','bl5_badminton','bl5_basket','bl5_tenis_lap','bl5_tenis_meja',
                'bl5_futsal','bl5_renang','bl5_beladiri','bl5_bilyard','bl5_or_lain'];

$totL = $totP = $totKK = 0;
foreach ($ling as $l) {
    $totL  += n($l['v']['bl3_laki'] ?? null);
    $totP  += n($l['v']['bl3_perempuan'] ?? null);
    $totKK += n($l['v']['bl3_keluarga'] ?? null);
}
$pekerjaan = jumlahKode($ling, $kodePekerjaan); arsort($pekerjaan);
$agama     = jumlahKode($ling, $kodeAgama);     arsort($agama);
$listrik   = jumlahKode($ling, $kodeListrik);
$ibadah    = jumlahKode($ling, $kodeIbadah);
$olahraga  = jumlahKode($ling, $kodeOR);        arsort($olahraga);

// ── Profil Kelurahan (kuesioner desa) tahun yang sama ──────────────────────
$st = $pdo->prepare("SELECT id FROM kuesioner WHERE desa_id=? AND tahun=? AND status='selesai' LIMIT 1");
$st->execute([$desa['id'], $tahun]);
$profilId = $st->fetchColumn();
$profil = [];
if ($profilId) {
    $st = $pdo->prepare("SELECT kode, nilai FROM kuesioner_nilai WHERE kuesioner_id=?");
    $st->execute([$profilId]);
    foreach ($st->fetchAll() as $r) $profil[$r['kode']] = $r['nilai'];
}
$blokPendidikan = $blokKesehatan = [];
foreach ($soalP as $blok => $items) {
    if (stripos($blok, 'PENDIDIKAN') !== false) $blokPendidikan = $items;
    if (stripos($blok, 'KESEHATAN') !== false)  $blokKesehatan  = $items;
}

// ── Tabel penduduk per RT/RW (jika admin mengisinya) ───────────────────────
$st = $pdo->prepare("SELECT * FROM penduduk WHERE desa_id=? ORDER BY rw, rt");
$st->execute([$desa['id']]);
$pendudukRt = $st->fetchAll();

// ── Tabel dinamis buatan admin ──────────────────────────────────────────────
$st = $pdo->prepare("SELECT id,kategori,judul,headers,`rows` FROM data_tabel WHERE desa_id=? ORDER BY kategori, created_at ASC");
$st->execute([$desa['id']]);
$tabelByKat = [];
foreach ($st->fetchAll() as $t) {
    $t['headers'] = json_decode($t['headers'], true) ?? [];
    $t['rows']    = json_decode($t['rows'], true) ?? [];
    $tabelByKat[$t['kategori']][] = $t;
}

// ── Helper tampilan ─────────────────────────────────────────────────────────
function pct(int $a, int $b): string { return $b > 0 ? number_format($a / $b * 100, 1, ',', '.') . '%' : '–'; }

/** Tabel "jenis — jumlah — bagian" dengan batang proporsi. */
function tabelSebaran(array $tot, array $lbl, string $judulKolom, bool $sembunyikanNol = false): void {
    $sum = array_sum($tot);
    $max = max($tot ?: [0]);
    echo '<table class="sum-table"><thead><tr><th>' . e($judulKolom) . '</th><th class="num">Jumlah</th><th class="num">Persen</th><th class="bar-col" aria-hidden="true"></th></tr></thead><tbody>';
    $nol = [];
    foreach ($tot as $k => $v) {
        if ($sembunyikanNol && $v === 0) { $nol[] = $lbl[$k] ?? $k; continue; }
        $w = $max > 0 ? round($v / $max * 100) : 0;
        echo '<tr><td>' . e($lbl[$k] ?? $k) . '</td><td class="num">' . fmtNum($v) . '</td><td class="num">' . pct($v, $sum)
           . '</td><td class="bar-col"><span class="bar"><i style="width:' . $w . '%"></i></span></td></tr>';
    }
    echo '</tbody><tfoot><tr><td>Jumlah</td><td class="num">' . fmtNum($sum) . '</td><td class="num">' . ($sum > 0 ? '100%' : '–') . '</td><td></td></tr></tfoot></table>';
    if ($nol) echo '<p class="sum-note">Tidak ada: ' . e(implode(', ', $nol)) . '.</p>';
}

$sections = [
    'kependudukan' => 'Kependudukan',
    'pekerjaan'    => 'Pekerjaan',
    'agama'        => 'Agama & listrik',
    'sarana'       => 'Ibadah & olahraga',
    'jalan'        => 'Jalan & drainase',
    'fasilitas'    => 'Pendidikan & kesehatan',
];
foreach ($tabelByKat as $kat => $_) $sections['t-' . katSlug($kat)] = $kat;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Data Kelurahan – <?= e($desa['nama']) ?> | Kecamatan Muaradua</title>
  <meta name="description" content="Ringkasan data Kelurahan <?= e($desa['nama']) ?>, Kecamatan Muaradua, OKU Selatan, dari hasil pendataan lingkungan dan profil kelurahan."/>
  <link rel="stylesheet" href="../../css/style.css"/>
  <style>
    .page-data { background: var(--site-bg, #F7F8FC); }
    .dl-wrap { display:flex; gap:1.75rem; align-items:flex-start; padding:2rem 0 3rem; }

    /* Sidebar */
    .dl-sidebar { width:220px; flex-shrink:0; background:#fff; border:1px solid var(--line,#E5E7EB);
                  border-radius:12px; padding:.75rem 0; position:sticky; top:80px; }
    .dl-sidebar ul { list-style:none; margin:0; padding:0; }
    .dl-sidebar a { display:block; padding:.55rem 1.1rem; font-size:.9rem; font-weight:500; color:var(--ink,#374151);
                    text-decoration:none; border-left:3px solid transparent; }
    .dl-sidebar a:hover { background:var(--site-bg,#F7F8FC); color:var(--navy,#1E3A5F); }
    .dl-sidebar a.active { color:var(--navy,#1E3A5F); border-left-color:var(--orange,#E8820C); font-weight:700; background:rgba(30,58,95,.05); }
    .dl-sidebar .dl-year { padding:.25rem 1.1rem .75rem; border-bottom:1px solid var(--line,#E5E7EB); margin-bottom:.5rem;
                           font-size:.82rem; color:var(--ink-soft,#6B7280); }
    .dl-sidebar .dl-year select { margin-left:.35rem; font:inherit; padding:.15rem .3rem; border:1px solid var(--line,#E5E7EB); border-radius:6px; }

    .dl-main { flex:1; min-width:0; }
    .ds { display:none; }
    .ds.active { display:block; }
    .ds h2 { font-size:1.35rem; color:var(--navy,#1E3A5F); margin:0 0 .3rem; }
    .ds .ds-lead { font-size:.9rem; color:var(--ink-soft,#6B7280); margin:0 0 1.25rem; max-width:70ch; }

    /* Angka ringkas */
    .fig-row { display:grid; grid-template-columns:repeat(4,1fr); gap:.75rem; margin-bottom:1.25rem; }
    .fig { background:#fff; border:1px solid var(--line,#E5E7EB); border-radius:10px; padding:.9rem 1rem; }
    .fig b { display:block; font-size:1.55rem; font-weight:800; color:var(--navy,#1E3A5F); line-height:1.2; }
    .fig span { font-size:.8rem; color:var(--ink-soft,#6B7280); }

    /* Kartu & tabel */
    .dc { background:#fff; border:1px solid var(--line,#E5E7EB); border-radius:12px; margin-bottom:1.25rem; overflow:hidden; }
    .dc-head { padding:.8rem 1.1rem; font-weight:700; font-size:.95rem; border-bottom:1px solid var(--line,#E5E7EB);
               display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
    .dc-head small { font-weight:500; color:var(--ink-soft,#6B7280); }
    .dc-body { overflow-x:auto; }
    .dc-body table { width:100%; border-collapse:collapse; font-size:.88rem; }
    .dc-body th { padding:.6rem .9rem; text-align:left; font-size:.78rem; font-weight:700; color:var(--ink-soft,#6B7280);
                  border-bottom:2px solid var(--line,#E5E7EB); white-space:nowrap; background:#FAFBFC; }
    .dc-body td { padding:.55rem .9rem; border-bottom:1px solid var(--line,#E5E7EB); }
    .dc-body tbody tr:last-child td { border-bottom:none; }
    .dc-body tfoot td { font-weight:700; border-top:2px solid var(--line,#E5E7EB); background:#FAFBFC; }
    .dc-body td:first-child { white-space:nowrap; }
    .dc-body .num { text-align:right; font-variant-numeric:tabular-nums; white-space:nowrap; }
    .dc-body .muted { color:var(--ink-soft,#9CA3AF); }
    .bar-col { width:32%; min-width:90px; }
    .bar { display:block; height:8px; background:#EEF1F5; border-radius:4px; overflow:hidden; }
    .bar i { display:block; height:100%; background:var(--navy,#1E3A5F); border-radius:4px; }
    .sum-note { font-size:.8rem; color:var(--ink-soft,#6B7280); margin:0; padding:.6rem 1.1rem .8rem; }
    .grid-2c { display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; }
    .grid-2c .dc { margin-bottom:0; }
    .grid-2c + .dc, .grid-2c + .grid-2c { margin-top:1.25rem; }

    .src-note { font-size:.8rem; color:var(--ink-soft,#6B7280); margin:-.5rem 0 1.25rem; }
    .notice { background:#FFF8EC; border:1px solid #F3D9A8; color:#7A4B00; border-radius:10px; padding:.8rem 1rem;
              font-size:.88rem; margin-bottom:1.25rem; }
    .empty-box { background:#fff; border:1px dashed var(--line,#D1D5DB); border-radius:12px; padding:2rem 1.25rem;
                 text-align:center; color:var(--ink-soft,#6B7280); }
    .empty-box h3 { color:var(--ink,#374151); font-size:1.05rem; margin:0 0 .35rem; }
    .empty-box p { margin:0 auto; max-width:55ch; font-size:.9rem; }

    @media (max-width: 900px) {
      .dl-wrap { flex-direction:column; }
      .dl-sidebar { width:100%; position:static; }
      .dl-sidebar ul { display:flex; flex-wrap:wrap; gap:.3rem; padding:0 .75rem; }
      .dl-sidebar a { border-left:none; border-radius:999px; padding:.35rem .8rem; font-size:.84rem; border:1px solid var(--line,#E5E7EB); }
      .dl-sidebar a.active { border-color:var(--navy,#1E3A5F); }
      .fig-row { grid-template-columns:repeat(2,1fr); }
      .grid-2c { grid-template-columns:1fr; }
    }
  </style>
</head>
<body class="page-data">

<?php $currentPage = 'data'; require '_navbar.php'; ?>

<?php pageHero([
  'crumb' => 'Data',
  'title' => 'Data Kelurahan ' . $desa['nama'],
  'lead'  => 'Ringkasan hasil pendataan lingkungan dan profil kelurahan tahun ' . $tahun . '.',
]); ?>

<div class="container">
  <div class="dl-wrap">

    <aside class="dl-sidebar" aria-label="Jenis data">
      <?php if (count($tahunList) > 1): ?>
      <form class="dl-year" method="get">
        <label>Tahun
          <select name="tahun" onchange="this.form.submit()">
            <?php foreach ($tahunList as $t): ?>
            <option value="<?= $t ?>" <?= $t === $tahun ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
          </select>
        </label>
      </form>
      <?php endif; ?>
      <ul>
        <?php $first = true; foreach ($sections as $id => $nama): ?>
        <li><a href="#<?= e($id) ?>" data-sec="<?= e($id) ?>" class="<?= $first ? 'active' : '' ?>"><?= e($nama) ?></a></li>
        <?php $first = false; endforeach; ?>
      </ul>
    </aside>

    <main class="dl-main">

      <?php
      // Catatan cakupan data lingkungan, dipakai di beberapa bagian.
      $cakupan = $lingFinal
        ? "Dari $lingFinal lingkungan dengan data final" . ($lingTerdaftar > $lingFinal ? " (dari $lingTerdaftar lingkungan yang sudah mulai diisi)" : '') . ", tahun $tahun."
        : '';
      $kosongLing = function () use ($tahun, $lingTerdaftar) { ?>
        <div class="empty-box">
          <h3>Belum ada data lingkungan yang final</h3>
          <p><?= $lingTerdaftar
                ? "Ada $lingTerdaftar lingkungan yang sudah diisi untuk tahun $tahun, tetapi belum ditandai selesai. Ringkasan tampil setelah admin menandai kuesioner lingkungan sebagai selesai."
                : "Kuesioner lingkungan tahun $tahun belum diisi. Ringkasan tampil setelah admin mengisi dan menandai kuesioner lingkungan sebagai selesai." ?></p>
        </div>
      <?php };
      ?>

      <!-- ── KEPENDUDUKAN ───────────────────────────────────────── -->
      <section id="ds-kependudukan" class="ds active" aria-labelledby="h-kependudukan">
        <h2 id="h-kependudukan">Kependudukan</h2>
        <p class="ds-lead">Jumlah penduduk dan keluarga di setiap lingkungan, dari kuesioner pendataan lingkungan.</p>

        <?php if (!$ling): $kosongLing(); else: ?>
        <?php if ($lingTerdaftar > $lingFinal): ?>
        <div class="notice"><?= $lingTerdaftar - $lingFinal ?> dari <?= $lingTerdaftar ?> lingkungan belum final, sehingga belum dihitung. Angka di halaman ini akan bertambah setelah semua lingkungan ditandai selesai.</div>
        <?php endif; ?>

        <div class="fig-row">
          <div class="fig"><b><?= fmtNum($totL + $totP) ?></b><span>Penduduk</span></div>
          <div class="fig"><b><?= fmtNum($totL) ?></b><span>Laki-laki</span></div>
          <div class="fig"><b><?= fmtNum($totP) ?></b><span>Perempuan</span></div>
          <div class="fig"><b><?= fmtNum($totKK) ?></b><span>Keluarga (KK)</span></div>
        </div>

        <div class="dc">
          <div class="dc-head">Penduduk per lingkungan <small><?= e($cakupan) ?></small></div>
          <div class="dc-body">
            <table>
              <thead><tr><th>Lingkungan</th><th class="num">Laki-laki</th><th class="num">Perempuan</th><th class="num">Jumlah</th><th class="num">Keluarga</th><th class="num">Rasio jenis kelamin</th><th class="num">Bagian</th></tr></thead>
              <tbody>
              <?php foreach ($ling as $l):
                $lk = n($l['v']['bl3_laki'] ?? null); $pr = n($l['v']['bl3_perempuan'] ?? null); ?>
                <tr>
                  <td><?= e($l['nama']) ?></td>
                  <td class="num"><?= fmtNum($lk) ?></td>
                  <td class="num"><?= fmtNum($pr) ?></td>
                  <td class="num"><strong><?= fmtNum($lk + $pr) ?></strong></td>
                  <td class="num"><?= fmtNum(n($l['v']['bl3_keluarga'] ?? null)) ?></td>
                  <td class="num"><?= $pr > 0 ? number_format($lk / $pr * 100, 1, ',', '.') : '–' ?></td>
                  <td class="num"><?= pct($lk + $pr, $totL + $totP) ?></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
              <tfoot><tr>
                <td>Jumlah</td><td class="num"><?= fmtNum($totL) ?></td><td class="num"><?= fmtNum($totP) ?></td>
                <td class="num"><?= fmtNum($totL + $totP) ?></td><td class="num"><?= fmtNum($totKK) ?></td>
                <td class="num"><?= $totP > 0 ? number_format($totL / $totP * 100, 1, ',', '.') : '–' ?></td><td class="num">100%</td>
              </tr></tfoot>
            </table>
          </div>
        </div>
        <p class="src-note">Rasio jenis kelamin = jumlah laki-laki per 100 perempuan.</p>
        <?php endif; ?>

        <?php if ($pendudukRt): ?>
        <div class="dc">
          <div class="dc-head">Penduduk per RT/RW <small>Diisi admin kelurahan</small></div>
          <div class="dc-body">
            <table>
              <thead><tr><th>RW</th><th>RT</th><th class="num">Laki-laki</th><th class="num">Perempuan</th><th class="num">Jumlah</th></tr></thead>
              <tbody>
              <?php foreach ($pendudukRt as $r): ?>
                <tr><td>RW <?= e($r['rw']) ?></td><td>RT <?= e($r['rt']) ?></td>
                  <td class="num"><?= fmtNum($r['laki_laki']) ?></td><td class="num"><?= fmtNum($r['perempuan']) ?></td>
                  <td class="num"><strong><?= fmtNum($r['total']) ?></strong></td></tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
        <?php endif; ?>
      </section>

      <!-- ── PEKERJAAN ──────────────────────────────────────────── -->
      <section id="ds-pekerjaan" class="ds" aria-labelledby="h-pekerjaan">
        <h2 id="h-pekerjaan">Pekerjaan</h2>
        <p class="ds-lead">Penduduk berusia 15 tahun ke atas menurut pekerjaan, dijumlahkan dari semua lingkungan.</p>
        <?php if (!$ling): $kosongLing(); else: ?>
        <div class="dc">
          <div class="dc-head">Penduduk 15 tahun ke atas menurut pekerjaan <small><?= e($cakupan) ?></small></div>
          <div class="dc-body"><?php tabelSebaran($pekerjaan, $lbl, 'Pekerjaan', true); ?></div>
        </div>
        <div class="dc">
          <div class="dc-head">Rincian per lingkungan</div>
          <div class="dc-body">
            <table>
              <thead><tr><th>Lingkungan</th>
                <?php foreach (array_keys($pekerjaan) as $k): if ($pekerjaan[$k] === 0) continue; ?><th class="num"><?= e($lbl[$k] ?? $k) ?></th><?php endforeach; ?>
              </tr></thead>
              <tbody>
              <?php foreach ($ling as $l): ?>
                <tr><td><?= e($l['nama']) ?></td>
                <?php foreach (array_keys($pekerjaan) as $k): if ($pekerjaan[$k] === 0) continue;
                  $v = $l['v'][$k] ?? null; ?>
                  <td class="num<?= ada($v) ? '' : ' muted' ?>"><?= ada($v) ? fmtNum(n($v)) : '–' ?></td>
                <?php endforeach; ?></tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
        <?php endif; ?>
      </section>

      <!-- ── AGAMA & LISTRIK ────────────────────────────────────── -->
      <section id="ds-agama" class="ds" aria-labelledby="h-agama">
        <h2 id="h-agama">Agama &amp; listrik</h2>
        <p class="ds-lead">Penduduk menurut agama dan keluarga menurut sumber listrik.</p>
        <?php if (!$ling): $kosongLing(); else: ?>
        <div class="grid-2c">
          <div class="dc">
            <div class="dc-head">Penduduk menurut agama</div>
            <div class="dc-body"><?php tabelSebaran($agama, $lbl, 'Agama', true); ?></div>
          </div>
          <div class="dc">
            <div class="dc-head">Keluarga menurut penggunaan listrik</div>
            <div class="dc-body"><?php tabelSebaran($listrik, $lbl, 'Sumber listrik'); ?></div>
          </div>
        </div>
        <p class="src-note" style="margin-top:.75rem"><?= e($cakupan) ?></p>
        <?php endif; ?>
      </section>

      <!-- ── IBADAH, DISABILITAS & OLAHRAGA ─────────────────────── -->
      <section id="ds-sarana" class="ds" aria-labelledby="h-sarana">
        <h2 id="h-sarana">Tempat ibadah, disabilitas &amp; olahraga</h2>
        <p class="ds-lead">Jumlah tempat ibadah, penyandang disabilitas, dan fasilitas olahraga di setiap lingkungan.</p>
        <?php if (!$ling): $kosongLing(); else:
          $ibadahAda = array_filter($ibadah); ?>
        <div class="dc">
          <div class="dc-head">Per lingkungan <small><?= e($cakupan) ?></small></div>
          <div class="dc-body">
            <table>
              <thead><tr><th>Lingkungan</th>
                <?php foreach (array_keys($ibadahAda ?: ['bl4_mesjid' => 0, 'bl4_mushola' => 0]) as $k): ?><th class="num"><?= e($lbl[$k]) ?></th><?php endforeach; ?>
                <th class="num">Penyandang disabilitas</th>
                <th class="num">Fasilitas olahraga</th>
              </tr></thead>
              <tbody>
              <?php $totDis = 0; $totOR = 0;
              foreach ($ling as $l):
                $dis = n($l['v']['bl4_disabilitas'] ?? null); $totDis += $dis;
                $or = 0; foreach ($kodeOR as $k) $or += n($l['v'][$k] ?? null); $totOR += $or; ?>
                <tr><td><?= e($l['nama']) ?></td>
                  <?php foreach (array_keys($ibadahAda ?: ['bl4_mesjid' => 0, 'bl4_mushola' => 0]) as $k): ?>
                  <td class="num"><?= fmtNum(n($l['v'][$k] ?? null)) ?></td>
                  <?php endforeach; ?>
                  <td class="num"><?= fmtNum($dis) ?></td>
                  <td class="num"><?= fmtNum($or) ?></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
              <tfoot><tr><td>Jumlah</td>
                <?php foreach (array_keys($ibadahAda ?: ['bl4_mesjid' => 0, 'bl4_mushola' => 0]) as $k): ?><td class="num"><?= fmtNum($ibadah[$k]) ?></td><?php endforeach; ?>
                <td class="num"><?= fmtNum($totDis) ?></td><td class="num"><?= fmtNum($totOR) ?></td>
              </tr></tfoot>
            </table>
          </div>
        </div>
        <div class="dc">
          <div class="dc-head">Fasilitas olahraga menurut jenis</div>
          <div class="dc-body"><?php tabelSebaran($olahraga, $lbl, 'Jenis fasilitas', true); ?></div>
        </div>
        <?php endif; ?>
      </section>

      <!-- ── JALAN & DRAINASE ───────────────────────────────────── -->
      <section id="ds-jalan" class="ds" aria-labelledby="h-jalan">
        <h2 id="h-jalan">Jalan &amp; drainase</h2>
        <p class="ds-lead">Kondisi jalan dan drainase serta usulan pembangunan dari setiap lingkungan.</p>
        <?php if (!$ling): $kosongLing(); else:
          $usul = ['bl6_jalan_baru' => 0, 'bl6_perbaikan_jalan' => 0, 'bl6_drainase_baru' => 0, 'bl6_perbaikan_drainase' => 0];
          $meter = function (array $v, string $k) use (&$usul) {
              if (($v[$k] ?? '') !== 'Ya') return '<span class="muted">–</span>';
              $m = n($v[$k . '_m'] ?? null); $usul[$k] += $m;
              return $m > 0 ? fmtNum($m) : '<span class="muted">Ya</span>';
          }; ?>
        <div class="dc">
          <div class="dc-head">Kondisi per lingkungan <small><?= e($cakupan) ?></small></div>
          <div class="dc-body">
            <table>
              <thead>
                <tr><th rowspan="2">Lingkungan</th><th rowspan="2">Masalah</th><th rowspan="2">Jalan terluas</th><th rowspan="2">Kondisi jalan</th><th rowspan="2">Sering tergenang</th><th rowspan="2">Drainase</th><th colspan="4" class="num">Usulan (meter)</th></tr>
                <tr><th class="num">Jalan baru</th><th class="num">Perbaikan jalan</th><th class="num">Drainase baru</th><th class="num">Perbaikan drainase</th></tr>
              </thead>
              <tbody>
              <?php foreach ($ling as $l): $v = $l['v'];
                $masalah = json_decode($v['bl6_masalah'] ?? '[]', true);
                $masalah = is_array($masalah) && $masalah ? implode(', ', $masalah) : '';
                $t = fn($k) => ada($v[$k] ?? null) ? e($v[$k]) : '<span class="muted">–</span>'; ?>
                <tr>
                  <td><?= e($l['nama']) ?></td>
                  <td><?= $masalah !== '' ? e($masalah) : '<span class="muted">–</span>' ?></td>
                  <td><?= $t('bl6_jenis_jalan') ?></td>
                  <td><?= $t('bl6_kondisi_jalan') ?></td>
                  <td><?= $t('bl6_tergenang') ?></td>
                  <td><?php
                    $dr = $v['bl6_drainase'] ?? '';
                    echo match (true) {
                        $dr === '' => '<span class="muted">–</span>',
                        stripos($dr, 'baik') !== false  => 'Ada, baik',
                        stripos($dr, 'rusak') !== false => 'Ada, rusak/tersumbat',
                        stripos($dr, 'tidak') !== false => 'Tidak ada',
                        default => e($dr),
                    }; ?></td>
                  <td class="num"><?= $meter($v, 'bl6_jalan_baru') ?></td>
                  <td class="num"><?= $meter($v, 'bl6_perbaikan_jalan') ?></td>
                  <td class="num"><?= $meter($v, 'bl6_drainase_baru') ?></td>
                  <td class="num"><?= $meter($v, 'bl6_perbaikan_drainase') ?></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
              <tfoot><tr><td colspan="6">Jumlah usulan</td>
                <?php foreach ($usul as $m): ?><td class="num"><?= fmtNum($m) ?></td><?php endforeach; ?>
              </tr></tfoot>
            </table>
          </div>
        </div>
        <p class="src-note">“Ya” tanpa angka berarti usulan ada tetapi panjangnya belum diisi.</p>
        <?php endif; ?>
      </section>

      <!-- ── PENDIDIKAN & KESEHATAN (PROFIL KELURAHAN) ──────────── -->
      <section id="ds-fasilitas" class="ds" aria-labelledby="h-fasilitas">
        <h2 id="h-fasilitas">Sarana pendidikan &amp; kesehatan</h2>
        <p class="ds-lead">Dari kuesioner Profil Kelurahan tahun <?= $tahun ?>. Rincian lengkapnya ada di halaman <a href="kuesioner.php?tahun=<?= $tahun ?>">Profil Kelurahan</a>.</p>
        <?php if (!$profil): ?>
        <div class="empty-box">
          <h3>Profil Kelurahan tahun <?= $tahun ?> belum final</h3>
          <p>Bagian ini tampil setelah admin mengisi dan menandai kuesioner Profil Kelurahan sebagai selesai.</p>
        </div>
        <?php else: ?>
        <div class="grid-2c">
          <?php foreach (['Sarana pendidikan' => $blokPendidikan, 'Sarana kesehatan' => $blokKesehatan] as $judul => $items): ?>
          <div class="dc">
            <div class="dc-head"><?= e($judul) ?></div>
            <div class="dc-body">
              <table>
                <tbody>
                <?php foreach ($items as $it):
                  if (($it['tipe'] ?? '') !== 'number') continue;
                  if (!empty($it['sub']) && stripos($it['sub'], 'Sarana') === false && $judul === 'Sarana kesehatan') echo '<tr><th colspan="2">' . e($it['sub']) . '</th></tr>';
                  $v = $profil[$it['kode']] ?? null; ?>
                  <tr><td><?= e($it['label']) ?></td>
                      <td class="num<?= ada($v) ? '' : ' muted' ?>"><?= ada($v) ? fmtNum(n($v)) : 'Belum diisi' ?></td></tr>
                <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </section>

      <!-- ── TABEL BUATAN ADMIN ─────────────────────────────────── -->
      <?php foreach ($tabelByKat as $kat => $tabels): $sid = 't-' . katSlug($kat); ?>
      <section id="ds-<?= e($sid) ?>" class="ds" aria-labelledby="h-<?= e($sid) ?>">
        <h2 id="h-<?= e($sid) ?>"><?= e($kat) ?></h2>
        <p class="ds-lead">Tabel data <?= e(strtolower($kat)) ?> yang ditambahkan admin kelurahan.</p>
        <?php foreach ($tabels as $tbl): ?>
        <div class="dc">
          <div class="dc-head"><?= e($tbl['judul']) ?></div>
          <div class="dc-body">
            <?php if (empty($tbl['headers'])): ?>
            <p class="sum-note">Tabel belum memiliki kolom.</p>
            <?php else: ?>
            <table>
              <thead><tr><?php foreach ($tbl['headers'] as $h): ?><th><?= e($h) ?></th><?php endforeach; ?></tr></thead>
              <tbody>
              <?php if (empty($tbl['rows'])): ?>
                <tr><td colspan="<?= count($tbl['headers']) ?>" class="muted">Belum ada baris data.</td></tr>
              <?php else: foreach ($tbl['rows'] as $row): ?>
                <tr>
                <?php foreach ($row as $cell):
                  if ($cell === null) continue;
                  if (is_array($cell)) {
                    $cs = (int)($cell['cs'] ?? 1); $rs = (int)($cell['rs'] ?? 1);
                    echo '<td' . ($cs > 1 ? ' colspan="' . $cs . '"' : '') . ($rs > 1 ? ' rowspan="' . $rs . '"' : '') . '>' . e($cell['v'] ?? '') . '</td>';
                  } else {
                    echo '<td>' . e($cell) . '</td>';
                  }
                endforeach; ?>
                </tr>
              <?php endforeach; endif; ?>
              </tbody>
            </table>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </section>
      <?php endforeach; ?>

    </main>
  </div>
</div>

<?php require '_footer.php'; ?>

<script>
  (function () {
    var links = document.querySelectorAll('.dl-sidebar a[data-sec]');
    function show(id, push) {
      var target = document.getElementById('ds-' + id);
      if (!target) return;
      document.querySelectorAll('.ds').forEach(function (s) { s.classList.remove('active'); });
      target.classList.add('active');
      links.forEach(function (a) { a.classList.toggle('active', a.dataset.sec === id); });
      if (push) history.replaceState(null, '', '#' + id);
    }
    links.forEach(function (a) {
      a.addEventListener('click', function (ev) {
        ev.preventDefault();
        show(a.dataset.sec, true);
        document.querySelector('.dl-main').scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });
    if (location.hash) show(location.hash.slice(1), false);
    window.addEventListener('hashchange', function () { show(location.hash.slice(1), false); });
  })();
</script>
</body>
</html>
