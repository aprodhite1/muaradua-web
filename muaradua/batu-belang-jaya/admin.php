<?php
require_once '../../config/db.php';
require_once '../../config/helpers.php';

$slug = getSlugFromPath();
$desa = getDesaBySlug($pdo, $slug);
if (!$desa) { http_response_code(404); die('<h2>Desa tidak ditemukan.</h2>'); }

// Proteksi halaman admin
requireAdminPage($desa, '');
$adminNama = $_SESSION['admin_nama'];

// Handle logout
if (isset($_GET['logout'])) {
    $_SESSION = []; session_destroy();
    header('Location: login.php'); exit;
}

// &#9472;&#9472; Dashboard counts &#9472;&#9472;
$totalBerita     = $pdo->prepare("SELECT COUNT(*) FROM berita     WHERE desa_id=?"); $totalBerita->execute([$desa['id']]);     $totalBerita    = $totalBerita->fetchColumn();
$totalInfografis = $pdo->prepare("SELECT COUNT(*) FROM infografis WHERE desa_id=?"); $totalInfografis->execute([$desa['id']]); $totalInfografis= $totalInfografis->fetchColumn();
$totalFotoDb     = $pdo->prepare("SELECT COUNT(*) FROM foto_desa  WHERE desa_id=?"); $totalFotoDb->execute([$desa['id']]);     $totalFotoDb    = $totalFotoDb->fetchColumn();
// Data tabel dinamis
$dataTabel = $pdo->prepare("SELECT id,kategori,judul,created_at FROM data_tabel WHERE desa_id=? ORDER BY kategori,created_at DESC"); $dataTabel->execute([$desa['id']]); $dataTabel=$dataTabel->fetchAll();
$totalDataTabel = count($dataTabel);
// Foto desa
$fotoData = $pdo->prepare("SELECT id, judul, filename, urutan FROM foto_desa WHERE desa_id=? ORDER BY urutan ASC, id ASC"); $fotoData->execute([$desa['id']]); $fotoData=$fotoData->fetchAll();
$totalFoto = count($fotoData);

// &#9472;&#9472; Panel data &#9472;&#9472;
$infografisData = $pdo->prepare("SELECT * FROM infografis WHERE desa_id=? ORDER BY created_at DESC"); $infografisData->execute([$desa['id']]); $infografisData=$infografisData->fetchAll();
$beritaData     = $pdo->prepare("SELECT * FROM berita     WHERE desa_id=? ORDER BY tanggal DESC, id DESC LIMIT 50"); $beritaData->execute([$desa['id']]); $beritaData=$beritaData->fetchAll();

// &#9472;&#9472; Data lingkungan: ambil jumlah dusun dari kuesioner terakhir &#9472;&#9472;
$tahunAdmin  = (int)(isset($_GET['ktahun']) ? $_GET['ktahun'] : date('Y'));
$stJmlDusun  = $pdo->prepare("SELECT kv.nilai FROM kuesioner k JOIN kuesioner_nilai kv ON kv.kuesioner_id=k.id WHERE k.desa_id=? AND k.tahun=? AND kv.kode='b6_jml_dusun' LIMIT 1");
$stJmlDusun->execute([$desa['id'], $tahunAdmin]);
$jmlDusunAdmin = (int)($stJmlDusun->fetchColumn() ?: 0);
// Status masing-masing lingkungan
$lingStatusAll = [];
if ($jmlDusunAdmin > 0) {
    $stLS = $pdo->prepare("SELECT no_lingkungan, nama_lingkungan, status FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=? ORDER BY no_lingkungan");
    $stLS->execute([$desa['id'], $tahunAdmin]);
    foreach ($stLS->fetchAll() as $ls) $lingStatusAll[$ls['no_lingkungan']] = $ls;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Dashboard Admin &mdash; Desa <?= e($desa['nama']) ?></title>
  <link rel="stylesheet" href="../../css/style.css"/>
  <style>
    body{background:var(--bg-light);margin:0;}
    .admin-layout{display:flex;min-height:100vh;}
    .admin-sidebar{width:240px;background:#0F2944;flex-shrink:0;display:flex;flex-direction:column;position:sticky;top:0;height:100vh;overflow-y:auto;}
    .admin-sidebar-brand{padding:1.5rem 1.25rem;border-bottom:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:.75rem;}
    .admin-sidebar-brand-icon{font-size:1.5rem;}
    .admin-sidebar-brand h3{color:var(--white);font-size:.95rem;margin:0;}
    .admin-sidebar-brand span{color:rgba(255,255,255,.5);font-size:.75rem;}
    .admin-sidebar-menu{padding:1rem 0;flex:1;}
    .admin-menu-label{padding:.5rem 1.25rem;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.4);}
    .admin-sidebar-menu a{display:flex;align-items:center;gap:.75rem;padding:.7rem 1.25rem;color:rgba(255,255,255,.7);text-decoration:none;font-size:.875rem;transition:var(--transition);}
    .admin-sidebar-menu a:hover,.admin-sidebar-menu a.active{background:rgba(255,255,255,.1);color:#fff;}
    .admin-sidebar-menu a.active{border-left:3px solid var(--accent);}
    .admin-main{flex:1;display:flex;flex-direction:column;overflow:hidden;}
    .admin-topbar{background:var(--white);border-bottom:1px solid var(--border);padding:.875rem 1.75rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;}
    .admin-topbar h4{font-size:1rem;margin:0;}
    .admin-topbar-right{display:flex;align-items:center;gap:1rem;}
    .admin-avatar{width:36px;height:36px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.9rem;}
    .admin-content{padding:1.75rem;flex:1;overflow-y:auto;}
    .admin-panel{display:none;} .admin-panel.active{display:block;}
    .admin-stats{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:1rem;margin-bottom:1.75rem;}
    .admin-stat-card{background:var(--white);border-radius:var(--radius-lg);padding:1.25rem 1.5rem;border:1px solid var(--border);display:flex;align-items:center;gap:1rem;}
    .admin-stat-icon{width:48px;height:48px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:1.5rem;}
    .admin-stat-info h5{font-size:.8rem;color:var(--text-light);font-weight:500;margin-bottom:.2rem;}
    .admin-stat-info .val{font-size:1.5rem;font-weight:800;color:var(--text-dark);}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
    .form-group{display:flex;flex-direction:column;gap:.35rem;margin-bottom:0;}
    .form-label{font-size:.8rem;font-weight:600;color:var(--text-mid);}
    .success-msg{background:#D1FAE5;border:1px solid #6EE7B7;color:#065F46;padding:.75rem 1rem;border-radius:var(--radius-sm);font-size:.875rem;margin-bottom:1rem;display:none;}
    @media(max-width:768px){.admin-sidebar{display:none;}.form-grid{grid-template-columns:1fr;}}
  </style>
</head>
<body>
<div class="admin-layout">

  <!-- SIDEBAR -->
  <aside class="admin-sidebar">
    <div class="admin-sidebar-brand">
      <div class="admin-sidebar-brand-icon"><?= e($desa['emoji']) ?></div>
      <div><h3>Dashboard Admin</h3><span>Kelurahan <?= e($desa['nama']) ?></span></div>
    </div>
        <nav class="admin-sidebar-menu">
      <div class="admin-menu-label">Menu Utama</div>
      <a href="#" class="active" onclick="showPanel('dashboard',this)">&#127968; Dashboard</a>
      <div class="admin-menu-label">Data Kelurahan</div>
      <a href="#" onclick="showPanel('infodesa',this)">&#127963; Info Kelurahan</a>
      <a href="#" onclick="showPanel('datadesa',this)">&#128203; Kelola Data Kelurahan</a>
      <div class="admin-menu-label">Konten</div>
      <a href="#" onclick="showPanel('infografis',this)">&#128200; Kelola Infografis</a>
      <a href="#" onclick="showPanel('berita',this)">&#128240; Berita Kelurahan</a>
      <a href="#" onclick="showPanel('foto',this)">&#128247; Foto Kelurahan</a>
      <div class="admin-menu-label">Kuesioner</div>
      <a href="#" onclick="showPanel('kuesioner',this)">&#128221; Kuesioner Kelurahan</a>
      <?php if ($jmlDusunAdmin > 0): ?>
      <a href="#" onclick="showPanel('lingkungan-list',this)" style="font-weight:600;">
        &#127960; Kuesioner Dusun/Lingkungan
        <span style="margin-left:auto;background:<?= array_sum(array_map(fn($l)=>$l['status']==="selesai"?1:0, $lingStatusAll)) === $jmlDusunAdmin ? '#059669':'#D97706' ?>;color:#fff;border-radius:20px;padding:.05rem .45rem;font-size:.7rem;">
          <?= array_sum(array_map(fn($l)=>$l['status']==="selesai"?1:0, $lingStatusAll)) ?>/<?= $jmlDusunAdmin ?>
        </span>
      </a>
      <?php for ($i=1; $i<=$jmlDusunAdmin; $i++):
        $ls  = $lingStatusAll[$i] ?? null;
        $nm  = ($ls['nama_lingkungan'] ?? '') ?: 'Lingkungan '.$i;
        $st  = $ls['status'] ?? '';
        $ico = $st==='selesai' ? '&#9989;' : ($st==='draft' ? '&#9999;' : '&#9675;');
      ?>
      <a href="#" onclick="showPanel('lingkungan-<?= $i ?>',this)"
         style="padding-left:2rem;font-size:.82rem;">
        <?= $ico ?> <?= htmlspecialchars($nm) ?>
      </a>
      <?php endfor; ?>
      <?php endif; ?>
      <div class="admin-menu-label">Akun</div>
      <a href="index.php" target="_blank">&#127760; Lihat Website</a>
      <a href="?logout=1" onclick="return confirm('Yakin ingin keluar?')">&#128682; Keluar</a>
    </nav>
  </aside>

  <div class="admin-main">
    <!-- TOP BAR -->
    <div class="admin-topbar">
      <h4>Dashboard Admin &mdash; Kelurahan <?= e($desa['nama']) ?></h4>
      <div class="admin-topbar-right">
        <a href="index.php" target="_blank" style="font-size:.82rem;color:var(--primary);">&#127760; Lihat Website</a>
        <div class="admin-avatar"><?= strtoupper(substr($adminNama,0,1)) ?></div>
        <div><div style="font-size:.85rem;font-weight:600;"><?= e($adminNama) ?></div><div style="font-size:.72rem;color:var(--text-light);"><?= e($_SESSION['admin_username']) ?></div></div>
        <a href="?logout=1" onclick="return confirm('Yakin keluar?')" style="color:var(--accent);font-size:.82rem;">&#128682; Keluar</a>
      </div>
    </div>

    <div class="admin-content">

      <!-- DASHBOARD -->
      <div id="panel-dashboard" class="admin-panel active animate-fade-in-up">
        <h3 style="margin-bottom:1.25rem;">&#127968; Selamat Datang, <?= e($adminNama) ?>!</h3>
        <div class="admin-stats">
          <div class="admin-stat-card"><div class="admin-stat-icon" style="background:#FFF8EE">&#128200;</div><div class="admin-stat-info"><h5>Infografis</h5><div class="val"><?= $totalInfografis ?></div></div></div>
          <div class="admin-stat-card"><div class="admin-stat-icon" style="background:#F0FFF4">&#128240;</div><div class="admin-stat-info"><h5>Berita</h5><div class="val"><?= $totalBerita ?></div></div></div>
          <div class="admin-stat-card"><div class="admin-stat-icon" style="background:#F5F0FF">&#128203;</div><div class="admin-stat-info"><h5>Tabel Data Kelurahan</h5><div class="val"><?= $totalDataTabel ?></div></div></div>
          <div class="admin-stat-card"><div class="admin-stat-icon" style="background:#FFF0F8">&#128247;</div><div class="admin-stat-info"><h5>Foto Kelurahan</h5><div class="val"><?= $totalFoto ?></div></div></div>
          <div class="admin-stat-card"><div class="admin-stat-icon" style="background:#E8F5E9">&#128221;</div><div class="admin-stat-info"><h5>Kuesioner <?= date('Y') ?></h5><div class="val"><?php
$cekKues = $pdo->prepare("SELECT status FROM kuesioner WHERE desa_id=? AND tahun=? LIMIT 1");
$cekKues->execute([$desa['id'], date('Y')]);
$kuesStatus = $cekKues->fetchColumn();
if ($kuesStatus === 'selesai') echo '<span style="color:#059669;font-size:.9rem;">&#9989; Selesai</span>';
elseif ($kuesStatus === 'draft') echo '<span style="color:#D97706;font-size:.9rem;">&#9999; Draft</span>';
else echo '<span style="color:#aaa;font-size:.85rem;">Belum</span>';
?></div></div></div>
        </div>
        <div class="card" style="margin-top:1.25rem;">
          <div class="card-header">&#128203; Aksi Cepat</div>
          <div class="card-body" style="display:flex;gap:1rem;flex-wrap:wrap;">
            <button class="btn" onclick="showPanel('infodesa',null)">&#127963; Info Kelurahan</button>
            <button class="btn btn-outline" onclick="showPanel('infografis',null)">&#128200; Infografis</button>
            <button class="btn btn-outline" onclick="showPanel('berita',null)">&#128240; Berita</button>
            <button class="btn btn-outline" onclick="showPanel('foto',null)">&#128247; Upload Foto</button>
            <button class="btn btn-outline" onclick="showPanel('kuesioner',null)">&#128221; Kuesioner</button>
            <a href="data.php" class="btn btn-outline" target="_blank">&#128202; Data Publik</a>
          </div>
        </div>
      </div>

      <!-- INFO KELURAHAN (ganti panel-penduduk) -->
      <div id="panel-infodesa" class="admin-panel animate-fade-in-up">
        <h3 style="margin-bottom:1.25rem;">&#127963; Info Kelurahan</h3>
        <div id="msg-infodesa" class="success-msg"></div>
        <div class="card">
          <div class="card-header">&#9998; Edit Informasi Kelurahan</div>
          <div class="card-body">
            <form id="formInfoDesa" enctype="multipart/form-data">
              <input type="hidden" name="desa_id" value="<?= (int)$desa['id'] ?>"/>
              <div class="form-grid">
                <div class="form-group">
                  <label class="form-label">Lurah / Kepala Kelurahan</label>
                  <input name="nama_lurah" class="form-input" placeholder="Nama Lurah" value="<?= e($desa['nama_lurah'] ?? '') ?>"/>
                </div>
                <div class="form-group">
                  <label class="form-label">Jumlah RT</label>
                  <input type="number" name="jumlah_rt" class="form-input" min="0" placeholder="0" value="<?= (int)($desa['jumlah_rt'] ?? 0) ?>"/>
                </div>
                <div class="form-group">
                  <label class="form-label">Jumlah Lingkungan / Dusun</label>
                  <input type="number" name="jumlah_lingkungan" class="form-input" min="0" placeholder="0" value="<?= (int)($desa['jumlah_lingkungan'] ?? 0) ?>"/>
                </div>
                <div class="form-group">
                  <label class="form-label">Jumlah Penduduk (jiwa)</label>
                  <input type="number" name="jumlah_penduduk" class="form-input" min="0" placeholder="0" value="<?= (int)($desa['jumlah_penduduk'] ?? 0) ?>"/>
                </div>
                <div class="form-group">
                  <label class="form-label">Luas Wilayah (km&#178;)</label>
                  <input type="number" step="0.01" name="luas_wilayah" class="form-input" min="0" placeholder="0.00" value="<?= (float)($desa['luas_wilayah'] ?? 0) ?>"/>
                </div>
              </div>
              <div class="form-group mt-3">
                <label class="form-label">&#128247; Ganti Foto Background Hero</label>
                <input type="file" name="foto_background" id="inputBg" class="form-input" accept="image/*"/>
                <div id="bgPreviewWrap" style="margin-top:.75rem;<?= $desa['foto_background'] ? '' : 'display:none;' ?>">
                  <img id="bgPreview" src="<?= $desa['foto_background'] ? '../../uploads/background/'.e($desa['foto_background']) : '' ?>" alt="Background Preview" style="max-height:180px;border-radius:8px;border:1px solid var(--border);object-fit:cover;width:100%;"/>
                  <?php if($desa['foto_background']): ?>
                  <p style="font-size:.78rem;color:var(--text-light);margin-top:.4rem;">Background saat ini. Upload baru untuk mengganti.</p>
                  <?php endif; ?>
                </div>
              </div>
              <button type="submit" class="btn mt-3">&#128190; Simpan Info Kelurahan</button>
            </form>
          </div>
        </div>
      </div>

      <!-- INFOGRAFIS -->
      <div id="panel-infografis" class="admin-panel animate-fade-in-up">
        <h3 style="margin-bottom:1.25rem;">&#128200; Kelola Infografis</h3>
        <div id="msg-infografis" class="success-msg"></div>
        <div class="card mb-3">
          <div class="card-header">&#162; Tambah Infografis Baru</div>
          <div class="card-body">
            <form id="formInfografis" enctype="multipart/form-data">
              <input type="hidden" name="desa_id" value="<?= (int)$desa['id'] ?>"/>
              <div class="form-grid">
                <div class="form-group"><label class="form-label">Judul Infografis</label><input name="judul" class="form-input" placeholder="Judul infografis" required/></div>
                <div class="form-group"><label class="form-label">Kategori</label>
                  <select name="kategori" class="form-input" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option>Kependudukan</option><option>Pendidikan</option><option>Ekonomi</option>
                    <option>Kesehatan</option><option>Infrastruktur</option><option>Pertanian</option><option>Sosial</option>
                  </select>
                </div>
                <div class="form-group"><label class="form-label">Emoji / Ikon</label><input name="emoji" class="form-input" placeholder="&#128200;" maxlength="5"/></div>
                <div class="form-group"><label class="form-label">Warna BG</label>
                  <select name="warna_bg" class="form-input">
                    <option value="#EEF3FA">Biru Muda</option><option value="#FFF8EE">Oranye Muda</option>
                    <option value="#F0FFF4">Hijau Muda</option><option value="#FFF0F0">Merah Muda</option><option value="#F5F0FF">Ungu Muda</option>
                  </select>
                </div>
              </div>
              <div class="form-group mt-2"><label class="form-label">Deskripsi Singkat</label><textarea name="deskripsi" class="form-input" rows="2" placeholder="Deskripsi singkat..."></textarea></div>
              <div class="form-group mt-2">
                <label class="form-label">&#128247; Upload Gambar (opsional, jpg/png/webp maks 5MB)</label>
                <input type="file" name="gambar" id="inputGambarInfografis" class="form-input" accept="image/*"/>
                <div id="infografisImgPreviewWrap" style="display:none;margin-top:.75rem;">
                  <img id="infografisImgPreview" src="" style="max-height:160px;border-radius:8px;border:1px solid var(--border);"/>
                </div>
              </div>
              <button type="submit" class="btn mt-3">&#10133; Tambah Infografis</button>
            </form>
          </div>
        </div>
        <div class="card">
          <div class="card-header flex-between"><span>&#128203; Daftar Infografis</span><a href="infografis.php" target="_blank" class="btn btn-outline btn-sm">Lihat Publik &#10145;</a></div>
          <div class="table-wrapper">
            <table id="tableInfografis">
              <thead><tr><th>Ikon</th><th>Judul</th><th>Kategori</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
              <tbody>
                <?php foreach($infografisData as $r): ?>
                <tr id="row-i-<?= $r['id'] ?>">
                  <td style="font-size:1.5rem"><?= e($r['emoji']) ?></td>
                  <td><?= e($r['judul']) ?></td>
                  <td><span class="badge badge-primary"><?= e($r['kategori']) ?></span></td>
                  <td style="font-size:.82rem;color:var(--text-light)"><?= e(substr($r['deskripsi'],0,60)) ?>...</td>
                  <td><button class="btn btn-danger btn-sm" onclick="hapusInfografis(<?= $r['id'] ?>)">Hapus</button></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- BERITA DESA (ganti pengumuman) -->
      <div id="panel-berita" class="admin-panel animate-fade-in-up">
        <h3 style="margin-bottom:1.25rem;">&#128240; Berita Desa</h3>
        <div id="msg-berita" class="success-msg"></div>
        <div class="card mb-3">
          <div class="card-header">&#10133; Tambah Berita Baru</div>
          <div class="card-body">
            <form id="formBerita" enctype="multipart/form-data">
              <input type="hidden" name="desa_id" value="<?= (int)$desa['id'] ?>"/>
              <div class="form-grid">
                <div class="form-group">
                  <label class="form-label">Judul Berita</label>
                  <input name="judul" class="form-input" placeholder="Judul berita" required/>
                </div>
                <div class="form-group">
                  <label class="form-label">Tanggal</label>
                  <input type="date" name="tanggal" class="form-input" value="<?= date('Y-m-d') ?>" required/>
                </div>
              </div>
              <div class="form-group mt-2">
                <label class="form-label">Isi Berita</label>
                <textarea name="isi" class="form-input" rows="5" placeholder="Tulis isi berita di sini..."></textarea>
              </div>
              <div class="form-group mt-2">
                <label class="form-label">&#128247; Foto Berita (opsional, maks 5MB)</label>
                <input type="file" name="foto" id="inputFotoBerita" class="form-input" accept="image/*"/>
                <div id="beritaPreviewWrap" style="display:none;margin-top:.75rem;">
                  <img id="beritaPreview" src="" alt="Preview" style="max-height:200px;border-radius:8px;border:1px solid var(--border);"/>
                </div>
              </div>
              <button type="submit" class="btn mt-3">&#128240; Simpan Berita</button>
            </form>
          </div>
        </div>
        <div class="card">
          <div class="card-header">&#128203; Daftar Berita (<?= count($beritaData) ?>)</div>
          <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1rem;padding:1rem;">
            <?php if(empty($beritaData)): ?>
            <p style="color:var(--text-light);grid-column:1/-1;text-align:center;padding:2rem;">Belum ada berita. Tambahkan berita pertama desa Anda!</p>
            <?php else: foreach($beritaData as $b): ?>
            <div id="row-br-<?= $b['id'] ?>" style="background:var(--bg-section);border-radius:10px;overflow:hidden;border:1px solid var(--border);">
              <?php if($b['foto']): ?>
              <img src="../../uploads/berita/<?= e($b['foto']) ?>" alt="<?= e($b['judul']) ?>" style="width:100%;height:160px;object-fit:cover;display:block;"/>
              <?php else: ?>
              <div style="width:100%;height:80px;background:linear-gradient(135deg,#1a3a5c,#0b7285);display:flex;align-items:center;justify-content:center;font-size:2rem;">&#128240;</div>
              <?php endif; ?>
              <div style="padding:.85rem;">
                <div style="font-weight:700;font-size:.9rem;margin-bottom:.3rem;"><?= e($b['judul']) ?></div>
                <div style="font-size:.75rem;color:var(--text-light);margin-bottom:.5rem;">&#128197; <?= date('d M Y', strtotime($b['tanggal'])) ?></div>
                <?php if($b['isi']): ?>
                <div style="font-size:.8rem;color:var(--text-mid);line-height:1.5;margin-bottom:.75rem;"><?= e(mb_substr($b['isi'],0,100)) ?>...</div>
                <?php endif; ?>
                <button class="btn btn-danger btn-sm" onclick="hapusBerita(<?= $b['id'] ?>)">&#128465; Hapus</button>
              </div>
            </div>
            <?php endforeach; endif; ?>
          </div>
        </div>
      </div>

      <!-- DATA DESA (Advanced Table Builder) -->
      <div id="panel-datadesa" class="admin-panel animate-fade-in-up">
        <h3 style="margin-bottom:1.25rem;">&#128203; Kelola Data Desa</h3>
        <div id="msg-datadesa" class="success-msg"></div>

        <!-- FORM BUILDER -->
        <div class="card mb-3">
          <div class="card-header flex-between">
            <span id="builderFormTitle">&#10133; Tambah Tabel Data Baru</span>
            <button type="button" id="btnCancelEditTabel" class="btn btn-outline btn-sm" style="display:none;" onclick="cancelEditTabel()">Batal Edit</button>
          </div>
          <div class="card-body">
            <form id="formDataDesa" onsubmit="submitDataDesa(event)">
              <input type="hidden" name="desa_id" value="<?= (int)$desa['id'] ?>"/>
              <input type="hidden" id="editingTabelId" value=""/>

              <div class="form-grid" style="grid-template-columns:1fr 1fr; margin-bottom: 1.25rem;">
                <div class="form-group">
                  <label class="form-label">Kategori</label>
                  <select name="kategori" id="inputKategori" class="form-input" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option>Kependudukan</option><option>Pendidikan</option>
                    <option>Ekonomi</option><option>Kesehatan</option>
                    <option>Infrastruktur</option><option>Pertanian</option>
                    <option>Sosial &amp; Budaya</option><option>Lainnya</option>
                  </select>
                </div>
                <div class="form-group">
                  <label class="form-label">Judul Tabel</label>
                  <input name="judul" id="inputJudul" class="form-input" placeholder="Contoh: Data Penduduk per RT/RW" required/>
                </div>
              </div>

              <!-- TOOLBAR ACTIONS -->
              <div style="background:var(--bg-section); padding:.75rem 1rem; border-radius:8px; border:1px solid var(--border); margin-bottom:1rem; display:flex; gap:.5rem; flex-wrap:wrap; align-items:center;">
                <span style="font-size:.78rem; font-weight:700; color:var(--text-light); text-transform:uppercase; margin-right:.25rem;">Aksi Spreadsheet:</span>
                <button type="button" class="btn btn-outline btn-sm" onclick="TBL.addRow()" title="Tambah Baris Baru">+ Baris</button>
                <button type="button" class="btn btn-outline btn-sm" onclick="TBL.addCol()" title="Tambah Kolom Baru">+ Kolom</button>
                <div style="width:1px; height:20px; background:var(--border); margin:0 .25rem;"></div>
                <button type="button" class="btn btn-outline btn-sm" onclick="TBL.mergeSelected()" title="Gabungkan sel yang dipilih">&#128279; Merge Sel</button>
                <button type="button" class="btn btn-outline btn-sm" onclick="TBL.unmergeSelected()" title="Pisahkan sel yang telah digabung">&#128275; Unmerge Sel</button>
                <div style="width:1px; height:20px; background:var(--border); margin:0 .25rem;"></div>
                <button type="button" class="btn btn-outline btn-sm" style="color:var(--red); border-color:#fca5a5;" onclick="TBL.deleteSelectedRow()" title="Hapus Baris Terpilih">&#128465; Hapus Baris</button>
                <button type="button" class="btn btn-outline btn-sm" style="color:var(--red); border-color:#fca5a5;" onclick="TBL.deleteSelectedCol()" title="Hapus Kolom Terpilih">&#128465; Hapus Kolom</button>
                <span id="tblSelectionStatus" style="margin-left:auto; font-size:.75rem; color:var(--text-light); font-weight:600;">Pilih sel/area untuk merge/unmerge</span>
              </div>

              <!-- SPREADSHEET GRID CONTAINER -->
              <div style="overflow-x:auto; border:1px solid var(--border); border-radius:8px; max-height:450px; background:#fff;">
                <table id="tableBuilder" style="border-collapse:collapse; min-width:100%; font-size:.85rem; user-select:none;">
                  <thead id="builderHeader"></thead>
                  <tbody id="builderBody"></tbody>
                </table>
              </div>

              <div style="margin-top:1.25rem; display:flex; gap:1rem; align-items:center;">
                <button type="submit" id="btnSubmitTabel" class="btn">&#128190; Simpan Tabel</button>
                <span style="font-size:.78rem; color:var(--text-light);">&#128161; <em>Petunjuk: Drag/shift-click sel untuk memilih area. Klik Merge Sel untuk menggabungkan kolom/baris.</em></span>
              </div>
            </form>
          </div>
        </div>

        <!-- DAFTAR TABEL YANG ADA -->
        <div class="card">
          <div class="card-header flex-between">
            <span>&#128202; Daftar Tabel Data Desa</span>
            <a href="data.php" target="_blank" class="btn btn-outline btn-sm">Lihat Publik &#10145;</a>
          </div>
          <div class="table-wrapper"><table id="tableDataDesa">
            <thead><tr><th>No</th><th>Kategori</th><th>Judul</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php if(empty($dataTabel)): ?>
              <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--text-light)">Belum ada tabel. Tambahkan menggunakan form di atas.</td></tr>
              <?php else: foreach($dataTabel as $i=>$t): ?>
              <tr id="row-dt-<?= $t['id'] ?>">
                <td><?= $i+1 ?></td>
                <td><span class="badge badge-primary"><?= e($t['kategori']) ?></span></td>
                <td><?= e($t['judul']) ?></td>
                <td style="font-size:.8rem;color:var(--text-light)"><?= date('d M Y', strtotime($t['created_at'])) ?></td>
                <td>
                  <button class="btn btn-outline btn-sm" style="margin-right:.3rem;" onclick="editDataTabel(<?= $t['id'] ?>)">&#9998; Edit</button>
                  <button class="btn btn-danger btn-sm" onclick="hapusDataTabel(<?= $t['id'] ?>)">&#128465; Hapus</button>
                </td>
              </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table></div>
        </div>
      </div><!-- /panel-datadesa -->

      <!-- FOTO DESA -->
      <div id="panel-foto" class="admin-panel animate-fade-in-up">
        <h3 style="margin-bottom:1.25rem;">&#128247; Kelola Foto Desa</h3>
        <div id="msg-foto" class="success-msg"></div>

        <!-- Upload Form -->
        <div class="card mb-3">
          <div class="card-header">&#160; Upload Foto Baru</div>
          <div class="card-body">
            <form id="formFoto" enctype="multipart/form-data">
              <input type="hidden" name="desa_id" value="<?= (int)$desa['id'] ?>"/>
              <div class="form-grid" style="grid-template-columns:1fr 1fr;">
                <div class="form-group">
                  <label class="form-label">Judul Foto (opsional)</label>
                  <input name="judul" class="form-input" placeholder="Contoh: Sawah di Musim Panen"/>
                </div>
                <div class="form-group">
                  <label class="form-label">Pilih Foto (jpg/png/webp, maks 5MB)</label>
                  <input type="file" name="foto" class="form-input" accept="image/*" required id="inputFoto"/>
                </div>
              </div>
              <!-- Preview -->
              <div id="fotoPreviewWrap" style="display:none;margin-top:.75rem;">
                <img id="fotoPreview" src="" alt="Preview" style="max-height:200px;border-radius:8px;border:1px solid var(--border);"/>
              </div>
              <button type="submit" class="btn mt-3">&#128247; Upload Foto</button>
            </form>
          </div>
        </div>

        <!-- Daftar Foto -->
        <div class="card">
          <div class="card-header flex-between">
            <span>&#128247; Daftar Foto (<?= $totalFoto ?>) &#8212; geser untuk melihat semua</span>
            <a href="index.php#foto-desa" target="_blank" class="btn btn-outline btn-sm">Lihat Publik &#10145;</a>
          </div>
          <div class="card-body">
            <?php if(empty($fotoData)): ?>
            <p style="text-align:center;color:var(--text-light);padding:2rem;">Belum ada foto. Upload foto pertama desa Anda!</p>
            <?php else: ?>
            <div id="fotoGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1rem;">
              <?php foreach($fotoData as $f): ?>
              <div id="foto-card-<?= $f['id'] ?>" style="background:var(--bg-section);border-radius:var(--radius-md);overflow:hidden;border:1px solid var(--border);">
                <img src="../../uploads/foto/<?= e($f['filename']) ?>" alt="<?= e($f['judul']) ?>" style="width:100%;height:150px;object-fit:cover;display:block;"/>
                <div style="padding:.6rem .75rem;">
                  <div style="font-size:.82rem;font-weight:600;color:var(--text-dark);margin-bottom:.4rem;"><?= e($f['judul'] ?: '(tanpa judul)') ?></div>
                  <button class="btn btn-danger btn-sm" onclick="hapusFoto(<?= $f['id'] ?>)">&#128465; Hapus</button>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div><!-- /panel-foto -->

      <?php include __DIR__ . '/panel_kuesioner.php'; ?>

      <?php
      // &#9472;&#9472; Panel daftar lingkungan (overview) 
      if ($jmlDusunAdmin > 0): ?>
      <div id="panel-lingkungan-list" class="admin-panel animate-fade-in-up">
        <h3 style="margin-bottom:1.25rem;">&#127960; Kuesioner Dusun / Lingkungan &mdash; Tahun <?= $tahunAdmin ?></h3>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem;">
          <?php for ($i=1; $i<=$jmlDusunAdmin; $i++):
            $ls  = $lingStatusAll[$i] ?? null;
            $nm  = ($ls['nama_lingkungan'] ?? '') ?: 'Lingkungan '.$i;
            $st  = $ls['status'] ?? 'belum';
            $bgC = $st==='selesai' ? '#D1FAE5' : ($st==='draft' ? '#FEF9C3' : '#F3F4F6');
            $bdC = $st==='selesai' ? '#059669' : ($st==='draft' ? '#D97706' : '#9CA3AF');
            $ico = $st==='selesai' ? '&#166;' : ($st==='draft' ? '' : '&mdash;&#185;');
            $lbl = $st==='selesai' ? 'Selesai' : ($st==='draft' ? 'Draft' : 'Belum Diisi');
          ?>
          <div style="background:<?=$bgC?>;border:2px solid <?=$bdC?>;border-radius:10px;padding:1.25rem;">
            <div style="font-size:1.5rem;margin-bottom:.5rem;"><?=$ico?></div>
            <div style="font-weight:700;font-size:.95rem;margin-bottom:.25rem;"><?= htmlspecialchars($nm) ?></div>
            <div style="font-size:.78rem;color:#555;margin-bottom:1rem;">Status: <strong><?=$lbl?></strong></div>
            <button class="btn btn-sm" onclick="showPanel('lingkungan-<?=$i?>',null)"
                    style="background:<?=$bdC?>;color:#fff;border:none;cursor:pointer;padding:.4rem .9rem;border-radius:6px;font-size:.82rem;font-weight:600;">
               <?= $st==='belum'?'Isi Kuesioner':'Edit Kuesioner' ?>
            </button>
          </div>
          <?php endfor; ?>
        </div>
      </div>

      <?php
      // &#9472;&#9472; Panel kuesioner per lingkungan 
      for ($i=1; $i<=$jmlDusunAdmin; $i++):
        $noLingAk = $i;
        include __DIR__ . '/panel_kuesioner_satu_lingkungan.php';
      endfor;
      endif; ?>

    </div><!-- /.admin-content -->
  </div><!-- /.admin-main -->
</div><!-- /.admin-layout -->

<script>
const DESA_ID = <?= (int)$desa['id'] ?>;
const BASE = (function() {
  const path = window.location.pathname;
  const idx = path.indexOf('/muaradua/');
  return (idx !== -1) ? path.substring(0, idx) : '';
})();


function showPanel(id, el) {
  document.querySelectorAll('.admin-panel').forEach(p => p.classList.remove('active'));
  const panel = document.getElementById('panel-' + id);
  if (panel) panel.classList.add('active');
  document.querySelectorAll('.admin-sidebar-menu a').forEach(a => a.classList.remove('active'));
  if (el) el.classList.add('active');
  // Sync sidebar active link by panel id
  const sideLink = document.querySelector(`.admin-sidebar-menu a[onclick*="'${id}'"]`);
  if (sideLink) sideLink.classList.add('active');
  try { sessionStorage.setItem('activePanel', id); } catch(e) {}
  return false;
}

// Auto-restore panel setelah redirect
(function() {
  const urlParams = new URLSearchParams(window.location.search);
  let panelToShow = null;
  if (urlParams.has('klingkungan')) {
    panelToShow = 'lingkungan-' + urlParams.get('klingkungan');
  } else if (urlParams.has('ktahun')) {
    panelToShow = 'kuesioner';
  }
  if (!panelToShow) {
    try { panelToShow = sessionStorage.getItem('activePanel'); } catch(e) {}
  }
  if (panelToShow && panelToShow !== 'dashboard') {
    showPanel(panelToShow, null);
  }
  try { sessionStorage.removeItem('activePanel'); } catch(e) {}
})();


// Helper aman untuk parse JSON respon server
async function safeFetchJson(res) {
  const text = await res.text();
  try {
    const match = text.match(/\{[\s\S]*\}|\[[\s\S]*\]/);
    if (match) {
      return JSON.parse(match[0]);
    }
    return JSON.parse(text);
  } catch (e) {
    console.error('Raw response:', text);
    throw new Error(text.replace(/<[^>]*>?/gm, '').trim().substring(0, 120) || 'Respon server tidak valid');
  }
}

function showMsg(id, txt, ok=true) {
  const el = document.getElementById('msg-' + id);
  el.style.display = 'block';
  el.style.background = ok ? '#D1FAE5' : '#FEF2F2';
  el.style.color = ok ? '#065F46' : '#B91C1C';
  el.style.borderColor = ok ? '#6EE7B7' : '#FECACA';
  el.textContent = (ok ? '✓ ' : ' ') + txt;
  setTimeout(() => { el.style.display = 'none'; }, 4000);
}

// --- INFO DESA ---
document.getElementById('inputBg')?.addEventListener('change', function(){
  const file = this.files[0]; if(!file) return;
  const reader = new FileReader();
  reader.onload = e => { document.getElementById('bgPreview').src = e.target.result; document.getElementById('bgPreviewWrap').style.display='block'; };
  reader.readAsDataURL(file);
});
document.getElementById('formInfoDesa')?.addEventListener('submit', async e => {
  e.preventDefault();
  const btn = e.target.querySelector('[type=submit]');
  btn.disabled=true; btn.textContent='Menyimpan...';
  try {
    const fd = new FormData(e.target);
    const res = await fetch(BASE + '/api/info_desa.php', { method:'POST', credentials:'same-origin', body:fd });
    const data = await safeFetchJson(res);
    showMsg('infodesa', data.message, data.success);
    if(data.success){ setTimeout(()=>location.reload(),1500); }
  } catch(err){ showMsg('infodesa','Gagal: '+err.message,false); }
  finally { btn.disabled=false; btn.textContent='&#128190; Simpan Info Kelurahan'; }
});

// --- INFOGRAFIS (dengan gambar upload) ---
document.getElementById('inputGambarInfografis')?.addEventListener('change', function(){
  const file = this.files[0]; if(!file) return;
  const reader = new FileReader();
  reader.onload = e => { document.getElementById('infografisImgPreview').src=e.target.result; document.getElementById('infografisImgPreviewWrap').style.display='block'; };
  reader.readAsDataURL(file);
});
document.getElementById('formInfografis').addEventListener('submit', async e => {
  e.preventDefault();
  const btn = e.target.querySelector('[type=submit]');
  btn.disabled=true; btn.textContent='Menyimpan...';
  try {
    const fd = new FormData(e.target);
    const res = await fetch(BASE + '/api/infografis.php', { method:'POST', credentials:'same-origin', body:fd });
    const data = await safeFetchJson(res);
    showMsg('infografis', data.message, data.success);
    if(data.success){ e.target.reset(); document.getElementById('infografisImgPreviewWrap').style.display='none'; location.reload(); }
  } catch(err){ showMsg('infografis','Gagal: '+err.message,false); }
  finally { btn.disabled=false; btn.textContent='&#10133; Tambah Infografis'; }
});

async function hapusInfografis(id) {
  if (!confirm('Hapus infografis ini?')) return;
  const res = await fetch(BASE + '/api/infografis.php?id=' + id, { method:'DELETE', credentials:'same-origin' });
  const data = await safeFetchJson(res);
  showMsg('infografis', data.message, data.success);
  if (data.success) { document.getElementById('row-i-' + id)?.remove(); }
}

// --- BERITA DESA ---
document.getElementById('inputFotoBerita')?.addEventListener('change', function(){
  const file = this.files[0]; if(!file) return;
  const reader = new FileReader();
  reader.onload = e => { document.getElementById('beritaPreview').src=e.target.result; document.getElementById('beritaPreviewWrap').style.display='block'; };
  reader.readAsDataURL(file);
});
document.getElementById('formBerita').addEventListener('submit', async e => {
  e.preventDefault();
  const btn = e.target.querySelector('[type=submit]');
  btn.disabled=true; btn.textContent='Menyimpan...';
  try {
    const fd = new FormData(e.target);
    const res = await fetch(BASE + '/api/berita.php', { method:'POST', credentials:'same-origin', body:fd });
    const data = await safeFetchJson(res);
    showMsg('berita', data.message, data.success);
    if(data.success){ e.target.reset(); document.getElementById('beritaPreviewWrap').style.display='none'; location.reload(); }
  } catch(err){ showMsg('berita','Gagal: '+err.message,false); }
  finally { btn.disabled=false; btn.textContent='&#128240; Simpan Berita'; }
});
async function hapusBerita(id) {
  if(!confirm('Hapus berita ini?')) return;
  const res = await fetch(BASE+'/api/berita.php?id='+id, {method:'DELETE',credentials:'same-origin'});
  const data = await safeFetchJson(res);
  showMsg('berita', data.message, data.success);
  if(data.success){ document.getElementById('row-br-'+id)?.remove(); }
}

// --- SPREADSHEET TABLE BUILDER LOGIC ---
const TBL = {
  headers: ['Kolom 1', 'Kolom 2', 'Kolom 3'],
  matrix: [
    ['-', '-', '-'],
    ['-', '-', '-']
  ],
  selStart: null,
  selEnd: null,
  isDragging: false,

  init() {
    this.render();
    document.addEventListener('mouseup', () => { this.isDragging = false; });
  },

  colName(n) {
    let name = '';
    while (n >= 0) {
      name = String.fromCharCode(65 + (n % 26)) + name;
      n = Math.floor(n / 26) - 1;
    }
    return name;
  },

  render() {
    const numRows = this.matrix.length;
    const numCols = this.headers.length;

    // Header HTML
    let hHtml = '<tr><th style="width:40px; background:var(--bg-section); border:1px solid var(--border); text-align:center; color:var(--text-light); font-size:.75rem; user-select:none;">#</th>';
    for (let c = 0; c < numCols; c++) {
      hHtml += `<th style="background:var(--bg-section); border:1px solid var(--border); padding:4px; min-width:120px;" onclick="TBL.selectCol(${c})">
        <div style="display:flex; align-items:center; gap:4px;">
          <span style="font-size:.7rem; font-weight:700; color:var(--primary); width:20px; text-align:center; cursor:pointer; user-select:none;" title="Pilih Kolom ${this.colName(c)}">${this.colName(c)}</span>
          <input type="text" class="form-input" style="padding:2px 6px; font-size:.8rem; font-weight:600; text-align:center;" value="${this.escape(this.headers[c])}" oninput="TBL.headers[${c}]=this.value" placeholder="Header ${c+1}"/>
        </div>
      </th>`;
    }
    hHtml += '</tr>';
    const headEl = document.getElementById('builderHeader');
    if (headEl) headEl.innerHTML = hHtml;

    // Body HTML
    let bHtml = '';
    for (let r = 0; r < numRows; r++) {
      bHtml += `<tr><td style="background:var(--bg-section); border:1px solid var(--border); text-align:center; font-weight:700; font-size:.75rem; color:var(--text-light); cursor:pointer; user-select:none;" onclick="TBL.selectRow(${r})" title="Pilih Baris ${r+1}">${r+1}</td>`;
      for (let c = 0; c < numCols; c++) {
        const cell = this.matrix[r] ? this.matrix[r][c] : null;
        if (cell === null && this.isCellHiddenByMerge(r, c)) {
          continue;
        }

        let isMerged = false;
        let cs = 1, rs = 1, val = '';
        if (typeof cell === 'object' && cell !== null) {
          isMerged = true;
          cs = cell.cs || 1;
          rs = cell.rs || 1;
          val = cell.v || '';
        } else {
          val = cell ?? '';
        }

        const bg = isMerged ? 'background:#f0fdf4;' : 'background:#fff;';
        const attrs = (cs > 1 ? ` colspan="${cs}"` : '') + (rs > 1 ? ` rowspan="${rs}"` : '');

        bHtml += `<td ${attrs} id="tbl-cell-${r}-${c}" data-r="${r}" data-c="${c}" style="padding:0; border:1px solid var(--border); ${bg}" 
          onmousedown="TBL.onCellMouseDown(${r},${c},event)" 
          onmouseenter="TBL.onCellMouseEnter(${r},${c})">
          <input type="text" class="form-input" style="border:none; background:transparent; width:100%; height:100%; padding:6px 8px; font-size:.85rem; outline:none;" value="${this.escape(val)}" oninput="TBL.setCellValue(${r},${c},this.value)"/>
        </td>`;
      }
      bHtml += '</tr>';
    }
    const bodyEl = document.getElementById('builderBody');
    if (bodyEl) bodyEl.innerHTML = bHtml;
    this.updateSelectionStyles();
  },

  isCellHiddenByMerge(r, c) {
    for (let or = 0; or <= r; or++) {
      for (let oc = 0; oc <= c; oc++) {
        if (or === r && oc === c) continue;
        const cell = this.matrix[or] ? this.matrix[or][oc] : null;
        if (typeof cell === 'object' && cell !== null) {
          if (or + (cell.rs || 1) - 1 >= r && oc + (cell.cs || 1) - 1 >= c) {
            return true;
          }
        }
      }
    }
    return false;
  },

  escape(str) {
    if (!str && str !== 0) return '';
    return String(str).replace(/"/g, '&quot;');
  },

  setCellValue(r, c, val) {
    const cell = this.matrix[r][c];
    if (typeof cell === 'object' && cell !== null) {
      cell.v = val;
    } else {
      this.matrix[r][c] = val;
    }
  },

  onCellMouseDown(r, c, e) {
    if (e.shiftKey && this.selStart) {
      this.selEnd = { r, c };
    } else {
      this.selStart = { r, c };
      this.selEnd = { r, c };
    }
    this.isDragging = true;
    this.updateSelectionStyles();
  },

  onCellMouseEnter(r, c) {
    if (this.isDragging) {
      this.selEnd = { r, c };
      this.updateSelectionStyles();
    }
  },

  selectRow(r) {
    this.selStart = { r, c: 0 };
    this.selEnd = { r, c: this.headers.length - 1 };
    this.updateSelectionStyles();
  },

  selectCol(c) {
    this.selStart = { r: 0, c };
    this.selEnd = { r: this.matrix.length - 1, c };
    this.updateSelectionStyles();
  },

  getNormalizedSel() {
    if (!this.selStart || !this.selEnd) return null;
    let r1 = Math.min(this.selStart.r, this.selEnd.r);
    let r2 = Math.max(this.selStart.r, this.selEnd.r);
    let c1 = Math.min(this.selStart.c, this.selEnd.c);
    let c2 = Math.max(this.selStart.c, this.selEnd.c);

    let changed = true;
    while (changed) {
      changed = false;
      for (let r = r1; r <= r2; r++) {
        for (let c = c1; c <= c2; c++) {
          const cell = this.matrix[r] ? this.matrix[r][c] : null;
          if (cell === null && this.isCellHiddenByMerge(r, c)) {
            for (let or = 0; or <= r; or++) {
              for (let oc = 0; oc <= c; oc++) {
                const oCell = this.matrix[or] ? this.matrix[or][oc] : null;
                if (typeof oCell === 'object' && oCell !== null) {
                  if (or + (oCell.rs||1) - 1 >= r && oc + (oCell.cs||1) - 1 >= c) {
                    if (or < r1) { r1 = or; changed = true; }
                    if (oc < c1) { c1 = oc; changed = true; }
                    if (or + (oCell.rs||1) - 1 > r2) { r2 = or + (oCell.rs||1) - 1; changed = true; }
                    if (oc + (oCell.cs||1) - 1 > c2) { c2 = oc + (oCell.cs||1) - 1; changed = true; }
                  }
                }
              }
            }
          } else if (typeof cell === 'object' && cell !== null) {
            if (r + (cell.rs||1) - 1 > r2) { r2 = r + (cell.rs||1) - 1; changed = true; }
            if (c + (cell.cs||1) - 1 > c2) { c2 = c + (cell.cs||1) - 1; changed = true; }
          }
        }
      }
    }
    return { r1, r2, c1, c2 };
  },

  updateSelectionStyles() {
    const sel = this.getNormalizedSel();
    const allTd = document.querySelectorAll('#builderBody td[id^="tbl-cell-"]');
    allTd.forEach(td => {
      const r = parseInt(td.getAttribute('data-r'));
      const c = parseInt(td.getAttribute('data-c'));
      let inSel = false;
      if (sel) {
        inSel = (r >= sel.r1 && r <= sel.r2 && c >= sel.c1 && c <= sel.c2);
      }
      if (inSel) {
        td.style.backgroundColor = '#e0f2fe';
        td.style.outline = '2px solid #0284c7';
        td.style.zIndex = '2';
        td.style.position = 'relative';
      } else {
        const cell = this.matrix[r] ? this.matrix[r][c] : null;
        const isMerged = (typeof cell === 'object' && cell !== null);
        td.style.backgroundColor = isMerged ? '#f0fdf4' : '#ffffff';
        td.style.outline = 'none';
        td.style.zIndex = 'auto';
        td.style.position = 'static';
      }
    });

    const statusEl = document.getElementById('tblSelectionStatus');
    if (!statusEl) return;
    if (!sel) {
      statusEl.textContent = 'Pilih sel/area untuk merge/unmerge';
      return;
    }
    const rows = sel.r2 - sel.r1 + 1;
    const cols = sel.c2 - sel.c1 + 1;
    statusEl.textContent = `Terpilih: Area ${rows} baris × ${cols} kolom`;
  },

  addRow() {
    const sel = this.getNormalizedSel();
    const numCols = this.headers.length;
    const newRow = Array(numCols).fill('-');
    if (sel) {
      this.matrix.splice(sel.r2 + 1, 0, newRow);
    } else {
      this.matrix.push(newRow);
    }
    this.render();
  },

  addCol() {
    const sel = this.getNormalizedSel();
    const insertIdx = sel ? sel.c2 + 1 : this.headers.length;
    this.headers.splice(insertIdx, 0, `Kolom ${this.headers.length + 1}`);
    for (let r = 0; r < this.matrix.length; r++) {
      this.matrix[r].splice(insertIdx, 0, '-');
    }
    this.render();
  },

  deleteSelectedRow() {
    if (this.matrix.length <= 1) { alert('Minimal harus ada 1 baris.'); return; }
    const sel = this.getNormalizedSel();
    const r1 = sel ? sel.r1 : this.matrix.length - 1;
    const r2 = sel ? sel.r2 : this.matrix.length - 1;
    this.unmergeRange(r1, r2, 0, this.headers.length - 1);
    this.matrix.splice(r1, r2 - r1 + 1);
    this.selStart = null; this.selEnd = null;
    this.render();
  },

  deleteSelectedCol() {
    if (this.headers.length <= 1) { alert('Minimal harus ada 1 kolom.'); return; }
    const sel = this.getNormalizedSel();
    const c1 = sel ? sel.c1 : this.headers.length - 1;
    const c2 = sel ? sel.c2 : this.headers.length - 1;
    this.unmergeRange(0, this.matrix.length - 1, c1, c2);
    this.headers.splice(c1, c2 - c1 + 1);
    for (let r = 0; r < this.matrix.length; r++) {
      this.matrix[r].splice(c1, c2 - c1 + 1);
    }
    this.selStart = null; this.selEnd = null;
    this.render();
  },

  unmergeRange(r1, r2, c1, c2) {
    for (let r = r1; r <= r2; r++) {
      for (let c = c1; c <= c2; c++) {
        const cell = this.matrix[r] ? this.matrix[r][c] : null;
        if (typeof cell === 'object' && cell !== null) {
          const val = cell.v || '';
          const cs = cell.cs || 1, rs = cell.rs || 1;
          for (let dr = 0; dr < rs; dr++) {
            for (let dc = 0; dc < cs; dc++) {
              if (this.matrix[r + dr]) {
                this.matrix[r + dr][c + dc] = (dr === 0 && dc === 0) ? val : '-';
              }
            }
          }
        }
      }
    }
  },

  mergeSelected() {
    const sel = this.getNormalizedSel();
    if (!sel) { alert('Silakan pilih sel/area yang ingin digabungkan.'); return; }
    if (sel.r1 === sel.r2 && sel.c1 === sel.c2) { alert('Pilih minimal 2 sel untuk digabungkan.'); return; }

    const combined = [];
    for (let r = sel.r1; r <= sel.r2; r++) {
      for (let c = sel.c1; c <= sel.c2; c++) {
        const cell = this.matrix[r][c];
        let val = '';
        if (typeof cell === 'object' && cell !== null) val = cell.v;
        else if (typeof cell === 'string') val = cell;
        if (val && val !== '-') combined.push(val);
      }
    }

    const mergedVal = combined.join(' ') || '-';
    const cs = sel.c2 - sel.c1 + 1;
    const rs = sel.r2 - sel.r1 + 1;

    for (let r = sel.r1; r <= sel.r2; r++) {
      for (let c = sel.c1; c <= sel.c2; c++) {
        if (r === sel.r1 && c === sel.c1) {
          this.matrix[r][c] = { v: mergedVal, cs, rs };
        } else {
          this.matrix[r][c] = null;
        }
      }
    }
    this.render();
  },

  unmergeSelected() {
    const sel = this.getNormalizedSel();
    if (!sel) { alert('Silakan pilih area sel yang digabungkan.'); return; }
    this.unmergeRange(sel.r1, sel.r2, sel.c1, sel.c2);
    this.render();
  },

  loadData(headers, rows) {
    this.headers = Array.isArray(headers) ? [...headers] : ['Kolom 1', 'Kolom 2'];
    this.matrix = Array.isArray(rows) ? JSON.parse(JSON.stringify(rows)) : [Array(this.headers.length).fill('-')];
    this.selStart = null; this.selEnd = null;
    this.render();
  }
};

// Initialize Table Builder on page load
document.addEventListener('DOMContentLoaded', () => { TBL.init(); });

async function submitDataDesa(e) {
  e.preventDefault();
  const desa_id = DESA_ID;
  const editingId = document.getElementById('editingTabelId').value;
  const kategori  = document.getElementById('inputKategori').value;
  const judul     = document.getElementById('inputJudul').value.trim();
  const headers   = TBL.headers.map(h => h.trim() || 'Kolom');
  const rows      = TBL.matrix;

  if (!kategori || !judul) { showMsg('datadesa','Kategori dan judul wajib diisi',false); return; }

  const btn = e.target.querySelector('[type=submit]');
  btn.disabled = true; btn.textContent = 'Menyimpan...';

  try {
    const url = editingId ? (BASE + '/api/data_tabel.php?id=' + editingId) : (BASE + '/api/data_tabel.php');
    const method = editingId ? 'PATCH' : 'POST';
    const res = await fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    });
    const data = await safeFetchJson(res);
    showMsg('datadesa', data.message, data.success);
    if (data.success) {
      setTimeout(() => location.reload(), 1500);
    }
  } catch(err) {
    showMsg('datadesa', 'Gagal: ' + err.message, false);
  } finally {
    btn.disabled = false;
    btn.textContent = editingId ? '&#128190; Perbarui Tabel' : '&#128190; Simpan Tabel';
  }
}

async function editDataTabel(id) {
  try {
    const res = await fetch(BASE + '/api/data_tabel.php?id=' + id, { credentials: 'same-origin' });
    const data = await safeFetchJson(res);
    if (data.success && data.data) {
      const t = data.data;
      document.getElementById('editingTabelId').value = t.id;
      document.getElementById('inputKategori').value = t.kategori;
      document.getElementById('inputJudul').value = t.judul;
      document.getElementById('builderFormTitle').innerHTML = '&#9998; Edit Tabel Data Kelurahan';
      document.getElementById('btnSubmitTabel').innerHTML = '&#128190; Perbarui Tabel';
      document.getElementById('btnCancelEditTabel').style.display = 'inline-block';
      TBL.loadData(t.headers, t.rows);
      showPanel('datadesa', null);
      document.getElementById('formDataDesa').scrollIntoView({ behavior: 'smooth' });
    } else {
      alert('Gagal mengambil data tabel.');
    }
  } catch(e) {
    alert('Terjadi kesalahan: ' + e.message);
  }
}

function cancelEditTabel() {
  document.getElementById('editingTabelId').value = '';
  document.getElementById('formDataDesa').reset();
  document.getElementById('builderFormTitle').innerHTML = '&#10133; Tambah Tabel Data Baru';
  document.getElementById('btnSubmitTabel').innerHTML = '&#128190; Simpan Tabel';
  document.getElementById('btnCancelEditTabel').style.display = 'none';
  TBL.loadData(['Kolom 1', 'Kolom 2', 'Kolom 3'], [['-', '-', '-'], ['-', '-', '-']]);
}

async function hapusDataTabel(id) {
  if (!confirm('Hapus tabel ini?')) return;
  const res  = await fetch(BASE + '/api/data_tabel.php?id=' + id, { method:'DELETE', credentials:'same-origin' });
  const data = await safeFetchJson(res);
  showMsg('datadesa', data.message, data.success);
  if (data.success) { document.getElementById('row-dt-' + id)?.remove(); }
}

// --- FOTO DESA ---
document.getElementById('inputFoto')?.addEventListener('change', function(){
  const file = this.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    document.getElementById('fotoPreview').src = e.target.result;
    document.getElementById('fotoPreviewWrap').style.display = 'block';
  };
  reader.readAsDataURL(file);
});

document.getElementById('formFoto')?.addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.target);
  const btn = e.target.querySelector('[type=submit]');
  btn.disabled = true; btn.textContent = ' Mengupload...';
  try {
    const res = await fetch(BASE + '/api/foto.php', { method:'POST', credentials:'same-origin', body: fd });
    const data = await safeFetchJson(res);
    showMsg('foto', data.message, data.success);
    if (data.success) { e.target.reset(); document.getElementById('fotoPreviewWrap').style.display='none'; location.reload(); }
  } catch(err) {
    showMsg('foto', 'Gagal upload: ' + err.message, false);
  } finally {
    btn.disabled = false; btn.textContent = '&#128247; Upload Foto';
  }
});

async function hapusFoto(id) {
  if (!confirm('Hapus foto ini? Tindakan tidak dapat dibatalkan.')) return;
  const res  = await fetch(BASE + '/api/foto.php?id=' + id + '&desa_id=' + DESA_ID, { method:'DELETE', credentials:'same-origin' });
  const data = await safeFetchJson(res);
  showMsg('foto', data.message, data.success);
  if (data.success) { document.getElementById('foto-card-' + id)?.remove(); }
}
</script>

</body>
</html>

