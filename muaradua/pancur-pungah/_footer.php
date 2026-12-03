<?php
/**
 * _footer.php — Footer bersama untuk semua halaman publik kelurahan.
 * Butuh: $desa, $pdo. File ini identik di semua folder kelurahan.
 */
$_kelLain = [];
try {
    $_st = $pdo->prepare("SELECT slug, nama FROM desa WHERE id <> ? ORDER BY nama");
    $_st->execute([$desa['id']]);
    $_kelLain = $_st->fetchAll();
} catch (Throwable $_e) { /* footer tetap tampil tanpa daftar */ }
?>
<footer class="site-footer">
  <div class="container">
    <div class="site-footer-grid">
      <div class="site-footer-id">
        <span class="site-brand-mark" aria-hidden="true"><?= e($desa['emoji']) ?></span>
        <div>
          <strong>Kelurahan <?= e($desa['nama']) ?></strong>
          <p>Kecamatan Muaradua, Kabupaten Ogan Komering Ulu Selatan, Sumatera Selatan</p>
        </div>
      </div>
      <div>
        <h4>Halaman</h4>
        <ul>
          <li><a href="index.php">Beranda</a></li>
          <li><a href="data.php">Data</a></li>
          <li><a href="infografis.php">Infografis</a></li>
          <li><a href="kuesioner.php">Profil Kelurahan</a></li>
          <li><a href="kuesioner-lingkungan.php">Data Lingkungan</a></li>
        </ul>
      </div>
      <div>
        <h4>Kelurahan lain</h4>
        <ul>
          <?php foreach ($_kelLain as $_k): ?>
          <li><a href="../<?= e($_k['slug']) ?>/index.php"><?= e($_k['nama']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h4>Kecamatan</h4>
        <ul>
          <li><a href="../../index.php">Portal Kecamatan Muaradua</a></li>
          <li><a href="../../rekap-kuesioner.php">Rekap kuesioner</a></li>
          <li><a href="login.php">Masuk admin</a></li>
        </ul>
      </div>
    </div>
    <div class="site-footer-bottom">
      &copy; <?= date('Y') ?> Kelurahan <?= e($desa['nama']) ?>, Kecamatan Muaradua
    </div>
  </div>
</footer>
