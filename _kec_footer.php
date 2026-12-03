<?php
/**
 * _kec_footer.php — Footer bersama untuk halaman tingkat kecamatan.
 * Butuh: $pdo.
 */
$_kecDesa = [];
try {
    $_kecDesa = $pdo->query("SELECT slug, nama FROM desa ORDER BY nama")->fetchAll();
} catch (Throwable $_e) { /* footer tetap tampil tanpa daftar */ }
?>
<footer class="site-footer">
  <div class="container">
    <div class="site-footer-grid">
      <div class="site-footer-id">
        <span class="site-brand-mark" aria-hidden="true">🏛️</span>
        <div>
          <strong>Kecamatan Muaradua</strong>
          <p>Jl. Merdeka No. 1, Muaradua 32211, Kabupaten Ogan Komering Ulu Selatan, Sumatera Selatan</p>
        </div>
      </div>
      <div>
        <h4>Kelurahan</h4>
        <ul>
          <?php foreach ($_kecDesa as $_d): ?>
          <li><a href="muaradua/<?= e($_d['slug']) ?>/index.php"><?= e($_d['nama']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h4>Halaman</h4>
        <ul>
          <li><a href="index.php#desa">Pilih kelurahan</a></li>
          <li><a href="index.php#tentang">Tentang kecamatan</a></li>
          <li><a href="index.php#layanan">Layanan informasi</a></li>
          <li><a href="rekap-kuesioner.php">Rekap kuesioner</a></li>
        </ul>
      </div>
      <div>
        <h4>Tautan resmi</h4>
        <ul>
          <li><a href="https://www.okuselatankab.go.id" target="_blank" rel="noopener">Pemkab OKU Selatan</a></li>
          <li><a href="https://sumsel.bps.go.id" target="_blank" rel="noopener">BPS Sumatera Selatan</a></li>
        </ul>
      </div>
    </div>
    <div class="site-footer-bottom">
      &copy; <?= date('Y') ?> Kecamatan Muaradua, Kabupaten OKU Selatan
    </div>
  </div>
</footer>
