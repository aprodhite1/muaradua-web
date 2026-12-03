<?php
/**
 * panel_kuesioner_satu_lingkungan.php
 * Di-include dari admin.php dalam loop: for ($i=1; $i<=$jmlDusunAdmin; $i++)
 * Variabel tersedia: $pdo, $desa, $tahunAdmin, $noLingAk (= $i)
 */
$soalL = require dirname(__DIR__, 2) . '/config/kuesioner_lingkungan.php';

// Ambil header lingkungan ini
$stLH = $pdo->prepare("SELECT * FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=? AND no_lingkungan=? LIMIT 1");
$stLH->execute([$desa['id'], $tahunAdmin, $noLingAk]);
$lHdr = $stLH->fetch() ?: null;

// Ambil nilai
$nilaiL = [];
if ($lHdr) {
    $stLV = $pdo->prepare("SELECT kode, nilai FROM kuesioner_lingkungan_nilai WHERE lingkungan_id=?");
    $stLV->execute([$lHdr['id']]);
    foreach ($stLV->fetchAll() as $r) $nilaiL[$r['kode']] = $r['nilai'];
}

// Nama lingkungan
$namaLing = ($lHdr['nama_lingkungan'] ?? '') ?: 'Lingkungan ' . $noLingAk;

if (!function_exists('cbChecked')) {
    function cbChecked($val) {
        if (!$val) return [];
        $arr = json_decode($val, true);
        return is_array($arr) ? $arr : [];
    }
}
?>
<div id="panel-lingkungan-<?= $noLingAk ?>" class="admin-panel animate-fade-in-up">

  <!-- Header Panel -->
  <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <button onclick="showPanel('lingkungan-list',null)"
            style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569;padding:.4rem .8rem;border-radius:6px;cursor:pointer;font-size:.82rem;">
      &#8592; Kembali ke Daftar
    </button>
    <h3 style="margin:0;">
      &#127960;&#65039; <?= htmlspecialchars($namaLing) ?>
      <span style="font-size:.75rem;font-weight:normal;color:var(--text-light);">&#8212; Tahun <?= $tahunAdmin ?></span>
    </h3>
    <?php if ($lHdr): ?>
    <span style="display:inline-block;padding:.2rem .65rem;border-radius:12px;font-size:.75rem;font-weight:700;<?= $lHdr['status']==='selesai'?'background:#D1FAE5;color:#065F46;':'background:#FEF9C3;color:#854D0E;' ?>">
      <?= $lHdr['status']==='selesai'?'&#9989; Selesai':'&#9999;&#65039; Draft' ?>
    </span>
    <?php endif; ?>
    <div style="margin-left:auto;display:flex;gap:.5rem;align-items:center;">
      <a href="../../api/download_kuesioner.php?desa_id=<?= (int)$desa['id'] ?>&tahun=<?= $tahunAdmin ?>&no=<?= $noLingAk ?>&format=ling_excel"
         class="btn btn-sm" style="background:#16a34a;color:#fff;border:none;padding:.4rem .8rem;border-radius:6px;text-decoration:none;font-size:.82rem;display:inline-flex;align-items:center;gap:.3rem;font-family:sans-serif;"
         title="Download Excel (CSV)">&#128190; Excel</a>
      <a href="../../api/download_kuesioner.php?desa_id=<?= (int)$desa['id'] ?>&tahun=<?= $tahunAdmin ?>&no=<?= $noLingAk ?>&format=ling_pdf"
         target="_blank"
         class="btn btn-sm" style="background:#dc2626;color:#fff;border:none;padding:.4rem .8rem;border-radius:6px;text-decoration:none;font-size:.82rem;display:inline-flex;align-items:center;gap:.3rem;font-family:sans-serif;"
         title="Download PDF / Cetak Dokumen">&#128196; PDF</a>
    </div>
  </div>

  <div id="msg-lingkungan-<?= $noLingAk ?>" class="success-msg"></div>

  <!-- KERTAS KUESIONER -->
  <div style="background:#e8ecf0;padding:1.25rem;">
  <div style="background:#fff;max-width:820px;margin:0 auto;padding:2cm 2.5cm;box-shadow:0 2px 20px rgba(0,0,0,.18);font-family:'Times New Roman',Times,serif;font-size:12pt;color:#000;line-height:1.5;">

    <!-- Kop -->
    <div style="border-bottom:4px double #000;padding-bottom:8px;margin-bottom:14px;text-align:center;">
      <div style="font-size:2rem;">&#128205;</div>
      <h1 style="font-size:13pt;margin:4px 0 2px;text-transform:uppercase;font-weight:700;">KUESIONER PENDATAAN POTENSI TINGKAT LINGKUNGAN</h1>
      <p style="font-size:9.5pt;margin:0;">Desa <?= e($desa['nama']) ?> &#183; Kecamatan Muaradua &#183; Kabupaten OKU Selatan &#183; Tahun <?= $tahunAdmin ?></p>
    </div>

    <!-- Judul -->
    <div style="text-align:center;margin:14px 0 18px;">
      <h2 style="font-size:13pt;font-weight:700;text-transform:uppercase;margin:0 0 3px;text-decoration:underline;">
        <?= htmlspecialchars($namaLing) ?>
      </h2>
    </div>

    <!-- FORM -->
    <form id="formSatuLing<?= $noLingAk ?>">
      <input type="hidden" name="desa_id"      value="<?= (int)$desa['id'] ?>"/>
      <input type="hidden" name="tahun"         value="<?= $tahunAdmin ?>"/>
      <input type="hidden" name="no_lingkungan" value="<?= $noLingAk ?>"/>

      <?php
      $noQ = 1;
      foreach ($soalL as $bagian => $pertanyaan):
      ?>
      <div style="margin-bottom:16px;">
        <div style="background:#0b3d6e;color:#fff;font-size:11pt;font-weight:700;padding:4px 10px;margin-bottom:8px;">
          <?= htmlspecialchars($bagian) ?>
        </div>
        <table style="width:100%;border-collapse:collapse;font-size:11pt;">
        <?php foreach ($pertanyaan as $p):
          $k    = $p['kode'];
          $tipe = $p['tipe'];
          $isRO = !empty($p['readonly']);
          $cond = $p['conditional'] ?? null;
          $val  = $nilaiL[$k] ?? ($isRO ? ($p['default'] ?? '') : '');
          // Sub-section header
          if (!empty($p['sub'])): ?>
        </table>
        <div style="background:#d8e8f8;color:#0b3d6e;font-size:10.5pt;font-weight:700;padding:3px 8px;margin:10px 0 4px;border-left:4px solid #0b3d6e;">
          <?= htmlspecialchars($p['sub']) ?>
        </div>
        <table style="width:100%;border-collapse:collapse;font-size:11pt;">
        <?php endif;
          // Conditional row visibility
          $rowId     = 'rl'.$noLingAk.'-'.preg_replace('/[^a-z0-9]/','',$k);
          $condStyle = '';
          if ($cond) {
            [$condKey, $condVal] = explode(':', $cond, 2);
            if (($nilaiL[$condKey] ?? '') !== $condVal) $condStyle = 'display:none;';
          }
        ?>
        <tr id="<?= $rowId ?>" style="<?= $condStyle ?>">
          <td style="width:5%;text-align:center;padding:3px 4px;vertical-align:middle;"><?= $noQ++ ?>.</td>
          <td style="width:44%;padding:3px 4px;vertical-align:middle;"><?= htmlspecialchars($p['label']) ?></td>
          <td style="width:2%;text-align:center;padding:3px 4px;vertical-align:middle;">:</td>
          <td style="width:49%;padding:3px 4px;vertical-align:middle;">

            <?php if ($isRO): ?>
              <span style="font-family:'Times New Roman',Times,serif;font-size:11pt;color:#0b3d6e;font-weight:600;padding:1px 4px;border-bottom:1px solid #bbb;display:inline-block;min-width:180px;background:#f5f8ff;"><?= htmlspecialchars($val) ?></span>
              <input type="hidden" name="nilai[<?=$k?>]" value="<?= htmlspecialchars($val, ENT_QUOTES) ?>"/>

            <?php elseif ($tipe === 'text'): ?>
              <input class="kf-input" type="text" name="nilai[<?=$k?>]"
                     value="<?= htmlspecialchars($val, ENT_QUOTES) ?>" placeholder="Isi di sini&#8230;"/>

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
                      onchange="slCondCheck<?= $noLingAk ?>(this,'<?= $k ?>')">
                <option value="">&#8212; Pilih &#8212;</option>
                <?php foreach ($p['opsi'] as $opt): ?>
                <option value="<?= htmlspecialchars($opt, ENT_QUOTES) ?>" <?= $val===$opt?'selected':'' ?>>
                  <?= htmlspecialchars($opt) ?>
                </option>
                <?php endforeach; ?>
              </select>

            <?php elseif ($tipe === 'yesno'): ?>
              <span style="display:inline-flex;gap:1.2rem;align-items:center;">
                <?php foreach (['Ya','Tidak'] as $yn): ?>
                <label style="cursor:pointer;font-size:11pt;display:inline-flex;align-items:center;gap:.3rem;">
                  <input type="radio" name="nilai[<?=$k?>]" value="<?=$yn?>"
                         onchange="slCondCheck<?= $noLingAk ?>(this,'<?=$k?>')"
                         <?= $val===$yn?'checked':'' ?>>
                  <?= $yn ?>
                </label>
                <?php endforeach; ?>
              </span>

            <?php elseif ($tipe === 'checkbox_group'): ?>
              <?php $checked = cbChecked($val); ?>
              <input type="hidden" name="nilai[<?=$k?>]" id="cbh<?=$noLingAk?>-<?=$k?>"
                     value="<?= htmlspecialchars($val, ENT_QUOTES) ?>"/>
              <span style="display:inline-flex;flex-wrap:wrap;gap:.9rem;">
                <?php foreach ($p['opsi'] as $opt): ?>
                <label style="cursor:pointer;font-size:11pt;display:inline-flex;align-items:center;gap:.3rem;">
                  <input type="checkbox"
                         data-cbg="cbh<?=$noLingAk?>-<?=$k?>"
                         value="<?= htmlspecialchars($opt, ENT_QUOTES) ?>"
                         onchange="cbSync(this)"
                         <?= in_array($opt, $checked)?'checked':'' ?>>
                  <?= htmlspecialchars($opt) ?>
                </label>
                <?php endforeach; ?>
              </span>

            <?php elseif ($tipe === 'textarea'): ?>
              <textarea class="kf-textarea" name="nilai[<?=$k?>]"
                        placeholder="<?= htmlspecialchars($p['label']) ?>"><?= htmlspecialchars($val, ENT_QUOTES) ?></textarea>
            <?php endif; ?>

          </td>
        </tr>
        <?php endforeach; ?>
        </table>
      </div>
      <?php endforeach; ?>

      <!-- Identitas Pengisi -->
      <div style="margin-bottom:16px;">
        <div style="background:#0b3d6e;color:#fff;font-size:11pt;font-weight:700;padding:4px 10px;margin-bottom:8px;">
          BLOK VII &#8212; IDENTITAS PENGISI
        </div>
        <table style="width:100%;border-collapse:collapse;font-size:11pt;">
          <tr>
            <td style="width:5%;text-align:center;padding:3px 4px;">1.</td>
            <td style="width:44%;padding:3px 4px;">Nama Lingkungan / Dusun</td>
            <td style="width:2%;text-align:center;">:</td>
            <td style="width:49%;padding:3px 4px;">
              <input class="kf-input" type="text" name="nama_lingkungan"
                     value="<?= htmlspecialchars($lHdr['nama_lingkungan'] ?? '', ENT_QUOTES) ?>"
                     placeholder="Nama Lingkungan <?= $noLingAk ?>" id="inputNamaLing<?= $noLingAk ?>"/>
            </td>
          </tr>
          <tr>
            <td style="text-align:center;padding:3px 4px;">2.</td>
            <td style="padding:3px 4px;">Nama Pengisi</td>
            <td style="text-align:center;">:</td>
            <td style="padding:3px 4px;"><input class="kf-input" type="text" name="pengisi_nama"
                 value="<?= htmlspecialchars($lHdr['pengisi_nama'] ?? '', ENT_QUOTES) ?>" placeholder="Nama Lengkap"/></td>
          </tr>
          <tr>
            <td style="text-align:center;padding:3px 4px;">3.</td>
            <td style="padding:3px 4px;">Jabatan</td>
            <td style="text-align:center;">:</td>
            <td style="padding:3px 4px;"><input class="kf-input" type="text" name="pengisi_jabatan"
                 value="<?= htmlspecialchars($lHdr['pengisi_jabatan'] ?? '', ENT_QUOTES) ?>" placeholder="Jabatan"/></td>
          </tr>
          <tr>
            <td style="text-align:center;padding:3px 4px;">4.</td>
            <td style="padding:3px 4px;">Status Pengisian</td>
            <td style="text-align:center;">:</td>
            <td style="padding:3px 4px;">
              <select class="kf-select" name="status">
                <option value="draft"   <?= ($lHdr['status']??'')!=='selesai'?'selected':'' ?>>&#9999;&#65039; Draft (masih bisa diedit)</option>
                <option value="selesai" <?= ($lHdr['status']??'')==='selesai'?'selected':'' ?>>&#9989; Selesai (siap tampil di website)</option>
              </select>
            </td>
          </tr>
        </table>
      </div>

      <!-- Tombol Simpan -->
      <div style="text-align:center;margin:1.5rem 0 1rem;font-family:Arial,sans-serif;">
        <button type="button" id="btnSL<?= $noLingAk ?>" onclick="simpanSatuLing(<?= $noLingAk ?>)"
                style="padding:.6rem 2rem;font-size:1rem;background:#0b3d6e;color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:700;">
          &#128190; Simpan Kuesioner <?= htmlspecialchars($namaLing) ?>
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
          <p><?= e($desa['nama']) ?>, <?= date('d') ?> <?= ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][(int)date('m')] ?> <?= $tahunAdmin ?></p>
          <p>Pengisi Kuesioner,</p>
          <div style="border-bottom:1px solid #333;margin:2.5cm .5cm .3cm;"></div>
          <strong><?= htmlspecialchars($lHdr['pengisi_nama'] ?? '( ................... )', ENT_QUOTES) ?></strong>
        </div>
      </div>

    </form>
  </div><!-- paper -->
  </div><!-- wrap -->

</div><!-- #panel-lingkungan-N -->

<script>
// COND_MAP untuk lingkungan <?= $noLingAk ?>
const COND_MAP_<?= $noLingAk ?> = <?php
  $cm = [];
  foreach ($soalL as $blk => $items) {
    foreach ($items as $item) {
      if (!empty($item['conditional'])) {
        $cm[preg_replace('/[^a-z0-9]/','', $item['kode'])] = [
          'rowId'   => 'rl'.$noLingAk.'-'.preg_replace('/[^a-z0-9]/','', $item['kode']),
          'condKey' => explode(':', $item['conditional'])[0],
          'condVal' => explode(':', $item['conditional'])[1],
        ];
      }
    }
  }
  echo json_encode(array_values($cm));
?>;

function slCondCheck<?= $noLingAk ?>(el, changedKey) {
  const curVal = el.type === 'radio' ? (el.checked ? el.value : '') : el.value;
  COND_MAP_<?= $noLingAk ?>.forEach(c => {
    if (c.condKey === changedKey) {
      const row = document.getElementById(c.rowId);
      if (!row) return;
      const show = curVal === c.condVal;
      row.style.display = show ? '' : 'none';
      if (!show) {
        row.querySelectorAll('input[type=number],input[type=text],input[type=tel]').forEach(i => i.value = '');
      }
    }
  });
}
</script>

<?php if ($noLingAk === 1): // Fungsi global hanya dideklarasikan SEKALI ?>
<script>
// &#9472;&#9472; Fungsi shared (dideklarasikan 1x untuk semua lingkungan) &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;

function cbSync(cb) {
  const hidId  = cb.dataset.cbg;
  const hidden = document.getElementById(hidId);
  if (!hidden) return;
  const checked = Array.from(document.querySelectorAll('[data-cbg="'+hidId+'"]:checked')).map(c => c.value);
  hidden.value = JSON.stringify(checked);
}

async function simpanSatuLing(n) {
  const btn  = document.getElementById('btnSL' + n);
  const orig = btn.textContent;
  btn.disabled = true; btn.textContent = '&#9203; Menyimpan&#8230;';

  const form    = document.getElementById('formSatuLing' + n);
  const fd      = new FormData(form);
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
      headers: { 'Content-Type': 'application/json' },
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
    const msg = document.getElementById('msg-lingkungan-' + n);
    msg.textContent = (d.success ? '&#9989; ' : '&#9888;&#65039; ') + (d.message || 'Terjadi kesalahan.');
    msg.style.display    = 'block';
    msg.style.background = d.success ? '#D1FAE5' : '#FEF2F2';
    msg.style.color      = d.success ? '#065F46' : '#B91C1C';
    msg.style.borderColor= d.success ? '#6EE7B7' : '#FECACA';
    if (d.success && payload.status === 'selesai') {
      setTimeout(() => {
        try { sessionStorage.setItem('activePanel','lingkungan-'+n); } catch(e){}
        location.reload();
      }, 1200);
    } else if (d.success) {
      setTimeout(() => { msg.style.display='none'; }, 3500);
    }
  } catch(e) {
    alert('Gagal: ' + e.message);
  } finally {
    btn.disabled = false; btn.textContent = orig;
  }
}
</script>
<?php endif; ?>

