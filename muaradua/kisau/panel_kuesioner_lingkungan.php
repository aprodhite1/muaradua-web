<?php
/**
 * panel_kuesioner_lingkungan.php
 * Di-include dari panel_kuesioner.php ketika $jmlDusun > 0
 * Variabel tersedia: $pdo, $desa, $kHeader, $nilai, $tahunAktif, $jmlDusun
 */
if (!isset($soalL) || !is_array($soalL)) {
    $soalL = require dirname(__DIR__, 2) . '/config/kuesioner_lingkungan.php';
}
if (!is_array($soalL)) {
    $soalL = [];
}
if (!isset($jmlDusun)) { $jmlDusun = 0; }
if (!isset($tahunAktif)) { $tahunAktif = (int)($_GET['ktahun'] ?? date('Y')); }
if (!isset($noLingAk)) { $noLingAk = max(1, (int)($_GET['klingkungan'] ?? 1)); }
$noLingAk = max(1, (int)$noLingAk);
if ((int)$jmlDusun > 0 && $noLingAk > (int)$jmlDusun) { $noLingAk = 1; }

$lHeader = null;
$nilaiL = [];
$statusLingkungan = [];

if (is_object($pdo) && method_exists($pdo, 'prepare') && is_array($desa) && isset($desa['id'])) {
    // Ambil header lingkungan aktif
    $stL = $pdo->prepare("SELECT * FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=? AND no_lingkungan=? LIMIT 1");
    $stL->execute([$desa['id'], $tahunAktif, $noLingAk]);
    $lHeader = $stL->fetch() ?: null;

    // Ambil nilai lingkungan aktif
    if ($lHeader) {
        $stLV = $pdo->prepare("SELECT kode, nilai FROM kuesioner_lingkungan_nilai WHERE lingkungan_id=?");
        $stLV->execute([$lHeader['id']]);
        foreach ($stLV->fetchAll() as $r) $nilaiL[$r['kode']] = $r['nilai'];
    }

    // Ambil status semua lingkungan
    $stAll = $pdo->prepare("SELECT no_lingkungan, status, nama_lingkungan FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=? ORDER BY no_lingkungan");
    $stAll->execute([$desa['id'], $tahunAktif]);
    foreach ($stAll->fetchAll() as $r) $statusLingkungan[$r['no_lingkungan']] = $r;
}

// Helper: render nilai checkbox_group dari JSON string
function lingGetCbChecked($val, $opsi) {
    if (!$val) return [];
    $arr = json_decode($val, true);
    return is_array($arr) ? $arr : [];
}
?>

<div id="panel-lingkungan" style="margin-top:2rem; font-family:Arial,sans-serif;">

  <!-- &#226;&#8221;&#8364;&#226;&#8221;&#8364; HEADER SEKSI &#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364; -->
  <div style="background:linear-gradient(135deg,#0b3d6e,#1a6098);color:#fff;border-radius:10px 10px 0 0;padding:1rem 1.5rem;display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
    <div>
      <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;opacity:.8;">Otomatis berdasarkan Blok VI</div>
      <div style="font-size:1.1rem;font-weight:700;">&#240;&#376;&#8220;&#141; Pendataan Potensi Tingkat Lingkungan</div>
    </div>
    <div style="margin-left:auto;display:flex;gap:.4rem;align-items:center;flex-wrap:wrap;">
      <span style="font-size:.82rem;opacity:.85;margin-right:.5rem;"><?= $jmlDusun ?> Lingkungan · Tahun <?= $tahunAktif ?></span>
      <a href="../../api/download_kuesioner.php?desa_id=<?= (int)$desa['id'] ?>&tahun=<?= $tahunAktif ?>&no=<?= $noLingAk ?>&format=ling_excel"
         class="btn btn-sm" style="background:#16a34a;color:#fff;border:none;padding:.3rem .7rem;border-radius:6px;text-decoration:none;font-size:.78rem;font-weight:600;display:inline-flex;align-items:center;gap:.3rem;font-family:sans-serif;"
         title="Download Excel (CSV)">&#128190; Excel</a>
      <a href="../../api/download_kuesioner.php?desa_id=<?= (int)$desa['id'] ?>&tahun=<?= $tahunAktif ?>&no=<?= $noLingAk ?>&format=ling_pdf"
         target="_blank"
         class="btn btn-sm" style="background:#dc2626;color:#fff;border:none;padding:.3rem .7rem;border-radius:6px;text-decoration:none;font-size:.78rem;font-weight:600;display:inline-flex;align-items:center;gap:.3rem;font-family:sans-serif;"
         title="Download PDF / Cetak Dokumen">&#128196; PDF</a>
    </div>
  </div>

  <!-- &#226;&#8221;&#8364;&#226;&#8221;&#8364; TAB LINGKUNGAN &#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364; -->
  <div style="background:#e8f0f8;padding:.65rem 1.25rem;display:flex;gap:.4rem;flex-wrap:wrap;border-left:3px solid #0b3d6e;border-right:3px solid #0b3d6e;">
    <?php for ($i=1; $i<=$jmlDusun; $i++):
      $sl   = $statusLingkungan[$i] ?? null;
      $stat = $sl['status'] ?? 'belum';
      $nama = ($sl['nama_lingkungan'] ?? '') ?: 'Lingkungan '.$i;
      $isAk = $i === $noLingAk;
      $col  = $stat === 'selesai' ? '#059669' : ($stat === 'draft' ? '#1a6098' : '#888');
      $bg   = $isAk ? $col : 'transparent';
      $fc   = $isAk ? '#fff' : $col;
      $ico  = $stat === 'selesai' ? '&#226;&#339;&#8221;' : ($stat === 'draft' ? '&#226;&#339;&#143;' : '&#226;&#8212;&#8249;');
    ?>
    <a href="?ktahun=<?=$tahunAktif?>&klingkungan=<?=$i?>"
       style="display:inline-flex;align-items:center;gap:.3rem;padding:.3rem .85rem;border-radius:20px;font-size:.8rem;font-weight:700;border:2px solid <?=$col?>;background:<?=$bg?>;color:<?=$fc?>;text-decoration:none;transition:.15s;">
      <?=$ico?> <?=$nama?>
    </a>
    <?php endfor; ?>
  </div>

  <!-- &#226;&#8221;&#8364;&#226;&#8221;&#8364; FORM KUESIONER LINGKUNGAN &#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364; -->
  <div style="background:#d8e6f2;padding:1.25rem;">
  <div style="background:#fff;max-width:820px;margin:0 auto;padding:2cm 2.5cm;box-shadow:0 2px 20px rgba(0,0,0,.18);font-family:'Times New Roman',Times,serif;font-size:12pt;color:#000;line-height:1.5;">

    <!-- Kop -->
    <div style="border-bottom:4px double #000;padding-bottom:8px;margin-bottom:14px;text-align:center;">
      <div style="font-size:2rem;"></div>
      <h1 style="font-size:13pt;margin:4px 0 2px;text-transform:uppercase;font-weight:700;">KUESIONER PENDATAAN POTENSI TINGKAT LINGKUNGAN</h1>
      <p style="font-size:9.5pt;margin:0;">Desa <?= e($desa['nama']) ?>  Kecamatan Muaradua  Kabupaten OKU Selatan  Tahun <?= $tahunAktif ?></p>
    </div>

    <!-- Judul -->
    <div style="text-align:center;margin:14px 0 18px;">
      <h2 style="font-size:13pt;font-weight:700;text-transform:uppercase;margin:0 0 3px;text-decoration:underline;">
        LINGKUNGAN <?= $noLingAk ?>
        <?php if ($lHeader && $lHeader['nama_lingkungan']): ?>
           <?= htmlspecialchars($lHeader['nama_lingkungan']) ?>
        <?php endif; ?>
      </h2>
      <?php if ($lHeader): ?>
      <div style="margin-top:6px;">
        <span style="display:inline-block;padding:.2rem .65rem;border-radius:12px;font-size:.75rem;font-weight:700;font-family:Arial,sans-serif;<?= $lHeader['status']==='selesai'?'background:#D1FAE5;color:#065F46;':'background:#FEF9C3;color:#854D0E;' ?>">
          <?= $lHeader['status']==='selesai'?'&#226;&#339;&#8230; Telah Diselesaikan':'&#226;&#339;&#143;&#239;&#184;&#143; Draft &#226;&#8364;&#8221; Belum Final' ?>
        </span>
      </div>
      <?php endif; ?>
    </div>

    <!-- FORM -->
    <form id="formLingkungan">
      <input type="hidden" name="desa_id"      value="<?= (int)$desa['id'] ?>"/>
      <input type="hidden" name="tahun"         value="<?= $tahunAktif ?>"/>
      <input type="hidden" name="no_lingkungan" value="<?= $noLingAk ?>"/>

      <?php
      $noQ = 1;
      foreach ($soalL as $bagian => $pertanyaan):
      ?>
      <div style="margin-bottom:16px;">
        <div style="background:#0b3d6e;color:#fff;font-size:11pt;font-weight:700;padding:4px 10px;margin-bottom:8px;"><?= htmlspecialchars($bagian) ?></div>
        <table style="width:100%;border-collapse:collapse;font-size:11pt;">
        <?php foreach ($pertanyaan as $p):
          $k    = $p['kode'];
          $tipe = $p['tipe'];
          $isRO = !empty($p['readonly']);
          $cond = $p['conditional'] ?? null;
          $val  = $nilaiL[$k] ?? ($isRO ? ($p['default'] ?? '') : '');
          // Sub-section
          if (!empty($p['sub'])): ?>
        </table>
        <div style="background:#d8e8f8;color:#0b3d6e;font-size:10.5pt;font-weight:700;padding:3px 8px;margin:10px 0 4px;border-left:4px solid #0b3d6e;"><?= htmlspecialchars($p['sub']) ?></div>
        <table style="width:100%;border-collapse:collapse;font-size:11pt;">
        <?php endif;
          // ID untuk conditional
          $rowId = 'row-ling-'.preg_replace('/[^a-z0-9]/','-',$k);
          $condStyle = '';
          if ($cond) {
            [$condKey,$condVal] = explode(':', $cond, 2);
            $parentVal = $nilaiL[$condKey] ?? '';
            if ($parentVal !== $condVal) $condStyle = 'display:none;';
          }
        ?>
        <tr id="<?=$rowId?>" style="<?=$condStyle?>">
          <td style="width:5%;text-align:center;padding:3px 4px;"><?= $noQ++ ?>.</td>
          <td style="width:44%;padding:3px 4px;"><?= htmlspecialchars($p['label']) ?></td>
          <td style="width:2%;text-align:center;padding:3px 4px;">:</td>
          <td style="width:49%;padding:3px 4px;">
            <?php if ($isRO): ?>
              <span style="font-family:'Times New Roman',Times,serif;font-size:11pt;color:#0b3d6e;font-weight:600;padding:1px 4px;border-bottom:1px solid #bbb;display:inline-block;min-width:180px;background:#f5f8ff;"><?= htmlspecialchars($val) ?></span>
              <input type="hidden" name="nilai[<?=$k?>]" value="<?= htmlspecialchars($val, ENT_QUOTES) ?>"/>

            <?php elseif ($tipe === 'text'): ?>
              <input class="kf-input" type="text" name="nilai[<?=$k?>]"
                     value="<?= htmlspecialchars($val, ENT_QUOTES) ?>" placeholder="Isi di sini&#226;&#8364;&#166;"/>

            <?php elseif ($tipe === 'phone'): ?>
              <input class="kf-input" type="tel" name="nilai[<?=$k?>]"
                     value="<?= htmlspecialchars($val, ENT_QUOTES) ?>" placeholder="08xxxxxxxxxx"/>

            <?php elseif ($tipe === 'number'): ?>
              <input class="kf-input" type="number" name="nilai[<?=$k?>]"
                     value="<?= $val !== '' ? (int)$val : '' ?>" placeholder="0" min="0"/>

            <?php elseif ($tipe === 'date'): ?>
              <input class="kf-input" type="date" name="nilai[<?=$k?>]"
                     value="<?= htmlspecialchars($val, ENT_QUOTES) ?>"/>

            <?php elseif ($tipe === 'select'): ?>
              <select class="kf-select" name="nilai[<?=$k?>]"
                      <?= $cond ? 'data-triggers-conditional="true"' : '' ?>
                      onchange="updateConditionals(this)">
                <option value="">&#226;&#8364;&#8221; Pilih &#226;&#8364;&#8221;</option>
                <?php foreach ($p['opsi'] as $opt): ?>
                <option value="<?= htmlspecialchars($opt, ENT_QUOTES) ?>" <?= $val===$opt?'selected':'' ?>><?= htmlspecialchars($opt) ?></option>
                <?php endforeach; ?>
              </select>

            <?php elseif ($tipe === 'yesno'): ?>
              <span style="display:inline-flex;gap:1.2rem;align-items:center;">
                <?php foreach (['Ya','Tidak'] as $yn): ?>
                <label style="cursor:pointer;font-size:11pt;display:inline-flex;align-items:center;gap:.3rem;">
                  <input type="radio" name="nilai[<?=$k?>]" value="<?=$yn?>"
                         data-cond-key="<?=$k?>"
                         onchange="updateConditionals(this)"
                         <?= $val===$yn?'checked':'' ?>>
                  <?= $yn ?>
                </label>
                <?php endforeach; ?>
              </span>

            <?php elseif ($tipe === 'checkbox_group'): ?>
              <?php $checked = lingGetCbChecked($val, $p['opsi']); ?>
              <input type="hidden" name="nilai[<?=$k?>]" id="cbhid-<?=$k?>" value="<?= htmlspecialchars($val, ENT_QUOTES) ?>"/>
              <span style="display:inline-flex;flex-wrap:wrap;gap:.9rem;">
                <?php foreach ($p['opsi'] as $opt): ?>
                <label style="cursor:pointer;font-size:11pt;display:inline-flex;align-items:center;gap:.3rem;">
                  <input type="checkbox"
                         data-cbgroup="<?=$k?>"
                         value="<?= htmlspecialchars($opt, ENT_QUOTES) ?>"
                         onchange="updateCheckboxGroup('<?=$k?>')"
                         <?= in_array($opt, $checked)?'checked':'' ?>>
                  <?= htmlspecialchars($opt) ?>
                </label>
                <?php endforeach; ?>
              </span>

            <?php elseif ($tipe === 'textarea'): ?>
              <textarea class="kf-textarea" name="nilai[<?=$k?>]" placeholder="<?= htmlspecialchars($p['label']) ?>"><?= htmlspecialchars($val, ENT_QUOTES) ?></textarea>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </table>
      </div>
      <?php endforeach; ?>

      <!-- Nama Lingkungan & Identitas Pengisi -->
      <div style="margin-bottom:16px;">
        <div style="background:#0b3d6e;color:#fff;font-size:11pt;font-weight:700;padding:4px 10px;margin-bottom:8px;">BLOK VII &#226;&#8364;&#8221; IDENTITAS PENGISI</div>
        <table style="width:100%;border-collapse:collapse;font-size:11pt;">
          <tr>
            <td style="width:5%;text-align:center;padding:3px 4px;">1.</td>
            <td style="width:44%;padding:3px 4px;">Nama Lingkungan / Dusun</td>
            <td style="width:2%;text-align:center;">:</td>
            <td style="width:49%;padding:3px 4px;">
              <input class="kf-input" type="text" name="nama_lingkungan"
                     value="<?= htmlspecialchars($lHeader['nama_lingkungan'] ?? '', ENT_QUOTES) ?>"
                     placeholder="Nama Lingkungan <?= $noLingAk ?>"/>
            </td>
          </tr>
          <tr>
            <td style="padding:3px 4px;text-align:center;">2.</td>
            <td style="padding:3px 4px;">Nama Pengisi</td><td style="text-align:center;">:</td>
            <td style="padding:3px 4px;"><input class="kf-input" type="text" name="pengisi_nama"
                 value="<?= htmlspecialchars($lHeader['pengisi_nama'] ?? '', ENT_QUOTES) ?>" placeholder="Nama Lengkap"/></td>
          </tr>
          <tr>
            <td style="padding:3px 4px;text-align:center;">3.</td>
            <td style="padding:3px 4px;">Jabatan</td><td style="text-align:center;">:</td>
            <td style="padding:3px 4px;"><input class="kf-input" type="text" name="pengisi_jabatan"
                 value="<?= htmlspecialchars($lHeader['pengisi_jabatan'] ?? '', ENT_QUOTES) ?>" placeholder="Jabatan"/></td>
          </tr>
          <tr>
            <td style="padding:3px 4px;text-align:center;">4.</td>
            <td style="padding:3px 4px;">Status Pengisian</td><td style="text-align:center;">:</td>
            <td style="padding:3px 4px;">
              <select class="kf-select" name="status">
                <option value="draft"   <?= ($lHeader['status']??'')!=='selesai'?'selected':'' ?>>&#226;&#339;&#143;&#239;&#184;&#143; Draft (masih bisa diedit)</option>
                <option value="selesai" <?= ($lHeader['status']??'')==='selesai'?'selected':'' ?>>&#226;&#339;&#8230; Selesai (siap tampil di website)</option>
              </select>
            </td>
          </tr>
        </table>
      </div>

      <!-- Tombol Simpan -->
      <div style="text-align:center;margin:1.5rem 0 1rem;font-family:Arial,sans-serif;">
        <button type="button" id="btnSimpanLing"
                onclick="simpanLingkungan()"
                style="padding:.6rem 2rem;font-size:1rem;background:#0b3d6e;color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:700;">
          &#240;&#376;&#8217;&#190; Simpan Lingkungan <?= $noLingAk ?>
        </button>
      </div>

      <!-- Tanda Tangan -->
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:2cm;margin-top:1.5cm;font-family:'Times New Roman',Times,serif;font-size:11pt;">
        <div style="text-align:center;">
          <p>Mengetahui,</p>
          <p>Kepala Desa <?= e($desa['nama']) ?></p>
          <div style="border-bottom:1px solid #333;margin:2.5cm .5cm .3cm;"></div>
          <strong><?= e($desa['nama_kepala_desa'] ?? '( ................... )') ?></strong>
        </div>
        <div style="text-align:center;">
          <p><?= e($desa['nama']) ?>, <?= date('d') ?> <?= ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][(int)date('m')] ?> <?= $tahunAktif ?></p>
          <p>Pengisi Kuesioner,</p>
          <div style="border-bottom:1px solid #333;margin:2.5cm .5cm .3cm;"></div>
          <strong><?= htmlspecialchars($lHeader['pengisi_nama'] ?? '( ................... )', ENT_QUOTES) ?></strong>
        </div>
      </div>

    </form>
  </div><!-- .paper -->
  </div><!-- .wrap -->

  <div id="msg-lingkungan" class="success-msg" style="max-width:820px;margin:.75rem auto 0;font-family:Arial,sans-serif;"></div>

</div><!-- #panel-lingkungan -->

<script>
// &#226;&#8221;&#8364;&#226;&#8221;&#8364; Conditional show/hide &#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;
function updateConditionals(triggerEl) {
  const key = triggerEl.name ? triggerEl.name.replace('nilai[','').replace(']','') : triggerEl.dataset.condKey;
  const val  = triggerEl.type === 'radio' ? (triggerEl.checked ? triggerEl.value : '') : triggerEl.value;
  // Cari semua baris yang conditional terhadap key ini
  const allRows = document.querySelectorAll('#formLingkungan tr[id^="row-ling-"]');
  allRows.forEach(row => {
    const inputs = row.querySelectorAll('input,select,textarea');
    inputs.forEach(inp => {
      const name = inp.name || '';
      const k2 = name.replace('nilai[','').replace(']','');
      // Cek apakah baris ini punya data-conditional pada element apapun
    });
  });
  // Pendekatan lebih sederhana: scan config via PHP-generated data
  if (typeof COND_MAP_LING !== 'undefined') {
    for (const [depKey, rule] of Object.entries(COND_MAP_LING)) {
      const [rKey, rVal] = rule.split(':');
      if (rKey === key) {
        const rowEl = document.getElementById('row-ling-' + depKey.replace(/_/g,'-'));
        if (rowEl) {
          const curVal = getRadioVal(key) || '';
          rowEl.style.display = (curVal === rVal) ? '' : 'none';
          if (curVal !== rVal) {
            // Reset conditional field
            rowEl.querySelectorAll('input[type=number],input[type=text]').forEach(i=>i.value='');
          }
        }
      }
    }
  }
}
function getRadioVal(name) {
  const radios = document.querySelectorAll('[name="nilai['+name+']"]');
  for (const r of radios) { if (r.checked) return r.value; }
  return '';
}

// Map conditional (generated from PHP config)
const COND_MAP_LING = <?php
  $condMap = [];
  foreach ($soalL as $block => $items) {
    foreach ($items as $item) {
      if (!empty($item['conditional'])) {
        $condMap[$item['kode']] = $item['conditional'];
      }
    }
  }
  echo json_encode($condMap);
?>;

// &#226;&#8221;&#8364;&#226;&#8221;&#8364; Checkbox group serializer &#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;
function updateCheckboxGroup(groupKey) {
  const boxes = document.querySelectorAll('[data-cbgroup="'+groupKey+'"]:checked');
  const vals  = Array.from(boxes).map(b=>b.value);
  const hidden = document.getElementById('cbhid-'+groupKey);
  if (hidden) hidden.value = JSON.stringify(vals);
}

// &#226;&#8221;&#8364;&#226;&#8221;&#8364; Simpan &#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;&#226;&#8221;&#8364;
async function simpanLingkungan() {
  const btn = document.getElementById('btnSimpanLing');
  btn.disabled = true; btn.textContent = '&#226;&#143;&#179; Menyimpan&#226;&#8364;&#166;';

  const form = document.getElementById('formLingkungan');
  const fd   = new FormData(form);
  const payload = { nilai: {} };
  for (const [k, v] of fd.entries()) {
    if (k.startsWith('nilai[')) {
      payload.nilai[k.slice(6,-1)] = v;
    } else {
      payload[k] = v;
    }
  }

  const apiUrl = new URL('../../api/kuesioner_lingkungan.php', window.location.href).toString();

  try {
    const r = await fetch(apiUrl, {
      method: 'POST',
      headers: { 'Content-Type':'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    });
    let d = null;
    let responseText = '';
    try {
      responseText = await r.text();
      d = responseText ? JSON.parse(responseText) : { success: false, message: 'Respons server kosong.' };
    } catch (parseErr) {
      d = { success: false, message: responseText || 'Respons server bukan JSON yang valid.' };
    }
    const msgEl = document.getElementById('msg-lingkungan');
    msgEl.textContent = d.message || 'Terjadi kesalahan.';
    msgEl.style.display = 'block';
    msgEl.style.background = d.success ? '#D1FAE5' : '#FEE2E2';
    msgEl.style.color = d.success ? '#065F46' : '#991B1B';
    msgEl.style.padding = '.6rem 1rem';
    msgEl.style.borderRadius = '8px';
    if (d.success && payload.status === 'selesai') {
      setTimeout(() => location.reload(), 1200);
    }
  } catch(e) {
    alert('Gagal: ' + e.message);
  } finally {
    btn.disabled = false;
    btn.textContent = '&#240;&#376;&#8217;&#190; Simpan Lingkungan <?= $noLingAk ?>';
  }
}
</script>

