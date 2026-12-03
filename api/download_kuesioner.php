<?php
/**
 * api/download_kuesioner.php
 * Endpoint unduh kuesioner Kelurahan dan Lingkungan (PDF / Excel / CSV / Print)
 * 
 * Parameter GET:
 * - desa_id (int) : ID kelurahan/desa
 * - tahun   (int) : Tahun kuesioner (default: tahun ini)
 * - format  (string) :
 *     - 'csv' | 'excel'           : Excel / CSV Kuesioner Kelurahan
 *     - 'pdf' | 'print'           : PDF / Cetak Kuesioner Kelurahan
 *     - 'ling' | 'ling_excel'     : Excel / CSV Kuesioner Lingkungan
 *     - 'ling_pdf' | 'ling_print' : PDF / Cetak Kuesioner Lingkungan
 * - no (int) : Nomor lingkungan (wajib jika format lingkungan)
 */
error_reporting(0);
ini_set('display_errors', '0');

require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/config/helpers.php';

$desaId = (int)($_GET['desa_id'] ?? 0);
$format = strtolower(trim($_GET['format'] ?? 'csv'));
$tahun  = (int)($_GET['tahun'] ?? date('Y'));
$noLing = (int)($_GET['no'] ?? 0);

if (!$desaId) {
    http_response_code(400);
    die('Desa ID tidak valid.');
}

// Ambil data desa
$stD = $pdo->prepare("SELECT * FROM desa WHERE id=? LIMIT 1");
$stD->execute([$desaId]);
$desa = $stD->fetch();
if (!$desa) {
    http_response_code(404);
    die('Data kelurahan tidak ditemukan.');
}
$namaDesa = $desa['nama'];

// Normalisasi alias format
if ($format === 'xls') $format = 'excel';
if ($format === 'ling_csv') $format = 'ling_excel';

// ============================================================
// 1. EXCEL / CSV KUESIONER KELURAHAN
// ============================================================
if ($format === 'csv' || $format === 'excel') {
    $stK = $pdo->prepare("SELECT * FROM kuesioner WHERE desa_id=? AND tahun=? LIMIT 1");
    $stK->execute([$desaId, $tahun]);
    $kHeader = $stK->fetch();

    $nilai = [];
    if ($kHeader) {
        $stN = $pdo->prepare("SELECT kode, nilai FROM kuesioner_nilai WHERE kuesioner_id=?");
        $stN->execute([$kHeader['id']]);
        foreach ($stN->fetchAll() as $r) {
            $nilai[$r['kode']] = $r['nilai'];
        }
    }

    $soal = require dirname(__DIR__) . '/config/kuesioner_soal.php';
    $filename = 'Kuesioner_Kelurahan_' . preg_replace('/[^a-zA-Z0-9]/', '_', $namaDesa) . '_' . $tahun . '.csv';

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $out = fopen('php://output', 'w');
    // UTF-8 BOM agar Microsoft Excel langsung membuka dengan encoding benar
    fputs($out, "\xEF\xBB\xBF");

    fputcsv($out, ['KUESIONER PENDATAAN POTENSI KELURAHAN ' . strtoupper($namaDesa)]);
    fputcsv($out, ['Kecamatan Muaradua, Kabupaten OKU Selatan - Tahun ' . $tahun]);
    fputcsv($out, ['Status Data', $kHeader ? strtoupper($kHeader['status'] ?? 'DRAFT') : 'BELUM DIISI']);
    fputcsv($out, ['Tanggal Pengisian', $kHeader['tanggal_pengisian'] ?? '-']);
    fputcsv($out, ['Pengisi', ($kHeader['pengisi_nama'] ?? '-') . ' (' . ($kHeader['pengisi_jabatan'] ?? '-') . ')']);
    fputcsv($out, []);
    fputcsv($out, ['No', 'Kode', 'Pertanyaan / Keterangan', 'Jawaban / Nilai']);

    $no = 1;
    foreach ($soal as $bagian => $pertanyaan) {
        fputcsv($out, ['--- ' . strtoupper($bagian) . ' ---']);
        foreach ($pertanyaan as $p) {
            if (!empty($p['sub'])) {
                fputcsv($out, ['', '', '[' . $p['sub'] . ']', '']);
            }
            $val = $nilai[$p['kode']] ?? ($p['default'] ?? '');
            if (is_array($val)) $val = implode(', ', $val);
            fputcsv($out, [$no++, $p['kode'], $p['label'] ?? $p['kode'], $val]);
        }
        fputcsv($out, []);
    }
    fclose($out);
    exit;
}

// ============================================================
// 2. PDF / CETAK KUESIONER KELURAHAN
// ============================================================
if ($format === 'pdf' || $format === 'print') {
    $stK = $pdo->prepare("SELECT * FROM kuesioner WHERE desa_id=? AND tahun=? LIMIT 1");
    $stK->execute([$desaId, $tahun]);
    $kHeader = $stK->fetch();

    $nilai = [];
    if ($kHeader) {
        $stN = $pdo->prepare("SELECT kode, nilai FROM kuesioner_nilai WHERE kuesioner_id=?");
        $stN->execute([$kHeader['id']]);
        foreach ($stN->fetchAll() as $r) {
            $nilai[$r['kode']] = $r['nilai'];
        }
    }
    $soal = require dirname(__DIR__) . '/config/kuesioner_soal.php';
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Kuesioner Kelurahan <?= e($namaDesa) ?> - Tahun <?= $tahun ?></title>
        <style>
            @page { size: A4; margin: 1.5cm; }
            body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; color: #000; line-height: 1.4; margin: 0; padding: 0; background: #f3f4f6; }
            .no-print { background: #1e293b; color: #fff; padding: 0.75rem 1.5rem; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 100; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
            .no-print button, .no-print a { background: #2563eb; color: #fff; border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: bold; cursor: pointer; text-decoration: none; font-size: 0.9rem; font-family: sans-serif; display: inline-flex; align-items: center; gap: 0.4rem; }
            .no-print button:hover, .no-print a:hover { background: #1d4ed8; }
            .no-print .btn-green { background: #16a34a; } .no-print .btn-green:hover { background: #15803d; }
            .no-print .btn-gray { background: #475569; } .no-print .btn-gray:hover { background: #334155; }
            .paper { background: #fff; width: 21cm; min-height: 29.7cm; margin: 1.5rem auto; padding: 1.5cm; box-shadow: 0 4px 20px rgba(0,0,0,0.1); box-sizing: border-box; }
            .kop { border-bottom: 3px double #000; text-align: center; padding-bottom: 8px; margin-bottom: 15px; }
            .kop h1 { font-size: 13pt; text-transform: uppercase; margin: 2px 0; font-weight: bold; }
            .kop p { font-size: 10pt; margin: 0; }
            .sec-title { background: #f1f5f9; font-weight: bold; font-size: 10.5pt; padding: 6px 8px; margin-top: 14px; border: 1px solid #cbd5e1; border-left: 4px solid #0f172a; text-transform: uppercase; }
            .sub-title { font-weight: bold; font-style: italic; font-size: 10pt; padding: 4px 8px; background: #fafafa; border-bottom: 1px solid #e2e8f0; }
            table { width: 100%; border-collapse: collapse; margin-top: 4px; font-size: 10pt; }
            th, td { border: 1px solid #cbd5e1; padding: 5px 8px; vertical-align: top; }
            th { background: #e2e8f0; text-align: left; font-weight: bold; }
            .col-no { width: 5%; text-align: center; }
            .col-label { width: 55%; }
            .col-val { width: 40%; font-weight: bold; }
            @media print {
                .no-print { display: none !important; }
                body { background: #fff; }
                .paper { width: 100%; margin: 0; padding: 0; box-shadow: none; }
                .sec-title { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            }
        </style>
    </head>
    <body>
        <div class="no-print">
            <span style="font-weight: bold; font-family: sans-serif;">📄 Pratinjau Dokumen PDF Kuesioner Kelurahan</span>
            <div style="display: flex; gap: 0.5rem;">
                <button onclick="window.print()">🖨️ Cetak / Simpan ke PDF</button>
                <a href="?desa_id=<?=$desaId?>&tahun=<?=$tahun?>&format=excel" class="btn-green">📊 Excel</a>
                <a href="javascript:history.back()" class="btn-gray">← Kembali</a>
            </div>
        </div>

        <div class="paper">
            <div class="kop">
                <h1>KUESIONER PENDATAAN POTENSI KELURAHAN <?= e(strtoupper($namaDesa)) ?></h1>
                <p>Kecamatan Muaradua · Kabupaten Ogan Komering Ulu Selatan · Tahun <?= $tahun ?></p>
                <p style="font-size: 9pt; color: #475569; margin-top: 4px;">Status: <strong><?= e(strtoupper($kHeader['status'] ?? 'DRAFT')) ?></strong> | Tanggal Pengisian: <?= e($kHeader['tanggal_pengisian'] ?? '-') ?> | Pengisi: <?= e($kHeader['pengisi_nama'] ?? '-') ?></p>
            </div>

            <?php foreach ($soal as $bagian => $pertanyaan): ?>
                <div class="sec-title"><?= e($bagian) ?></div>
                <table>
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th class="col-label">Pertanyaan / Keterangan</th>
                            <th class="col-val">Jawaban / Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($pertanyaan as $p): ?>
                            <?php if (!empty($p['sub'])): ?>
                                <tr>
                                    <td colspan="3" class="sub-title"><?= e($p['sub']) ?></td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <td class="col-no"><?=$no++?></td>
                                <td class="col-label"><?= e($p['label'] ?? $p['kode']) ?></td>
                                <td class="col-val">
                                    <?php
                                    $val = $nilai[$p['kode']] ?? ($p['default'] ?? '');
                                    if ($val === '' || $val === null) {
                                        echo '<span style="color:#aaa;font-weight:normal;font-style:italic;">-</span>';
                                    } else {
                                        echo e($val);
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endforeach; ?>
        </div>

        <script>
            // Otomatis picu dialog cetak jika diakses via tombol cetak
            <?php if (isset($_GET['autoprint'])): ?>
                window.onload = function() { window.print(); };
            <?php endif; ?>
        </script>
    </body>
    </html>
    <?php
    exit;
}

// ============================================================
// 3. EXCEL / CSV KUESIONER LINGKUNGAN
// ============================================================
if ($format === 'ling' || $format === 'ling_excel' || $format === 'ling_csv') {
    if (!$noLing) {
        http_response_code(400);
        die('Nomor lingkungan (no) wajib diisi.');
    }

    $stL = $pdo->prepare("SELECT * FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=? AND no_lingkungan=? LIMIT 1");
    $stL->execute([$desaId, $tahun, $noLing]);
    $lHdr = $stL->fetch();

    $nilaiL = [];
    if ($lHdr) {
        $stV = $pdo->prepare("SELECT kode, nilai FROM kuesioner_lingkungan_nilai WHERE lingkungan_id=?");
        $stV->execute([$lHdr['id']]);
        foreach ($stV->fetchAll() as $r) {
            $nilaiL[$r['kode']] = $r['nilai'];
        }
    }

    $soalL = require dirname(__DIR__) . '/config/kuesioner_lingkungan.php';
    $namaLing = $lHdr['nama_lingkungan'] ?? ('Lingkungan_' . $noLing);
    $filename = 'Kuesioner_' . preg_replace('/[^a-zA-Z0-9]/', '_', $namaLing) . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $namaDesa) . '_' . $tahun . '.csv';

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $out = fopen('php://output', 'w');
    fputs($out, "\xEF\xBB\xBF");

    fputcsv($out, ['KUESIONER PENDATAAN POTENSI ' . strtoupper($namaLing)]);
    fputcsv($out, ['Kelurahan ' . $namaDesa . ', Kecamatan Muaradua - Tahun ' . $tahun]);
    fputcsv($out, ['Status Data', $lHdr ? strtoupper($lHdr['status'] ?? 'DRAFT') : 'BELUM DIISI']);
    fputcsv($out, []);
    fputcsv($out, ['No', 'Kode', 'Pertanyaan / Keterangan', 'Jawaban / Nilai']);

    $no = 1;
    foreach ($soalL as $bagian => $pertanyaan) {
        fputcsv($out, ['--- ' . strtoupper($bagian) . ' ---']);
        foreach ($pertanyaan as $p) {
            if (!empty($p['sub'])) {
                fputcsv($out, ['', '', '[' . $p['sub'] . ']', '']);
            }
            $val = $nilaiL[$p['kode']] ?? ($p['default'] ?? '');
            if ($p['tipe'] === 'checkbox_group' && $val) {
                $arr = json_decode($val, true);
                if (is_array($arr)) $val = implode(', ', $arr);
            }
            fputcsv($out, [$no++, $p['kode'], $p['label'] ?? $p['kode'], $val]);
        }
        fputcsv($out, []);
    }
    fclose($out);
    exit;
}

// ============================================================
// 4. PDF / CETAK KUESIONER LINGKUNGAN
// ============================================================
if ($format === 'ling_pdf' || $format === 'ling_print') {
    if (!$noLing) {
        http_response_code(400);
        die('Nomor lingkungan (no) wajib diisi.');
    }

    $stL = $pdo->prepare("SELECT * FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=? AND no_lingkungan=? LIMIT 1");
    $stL->execute([$desaId, $tahun, $noLing]);
    $lHdr = $stL->fetch();

    $nilaiL = [];
    if ($lHdr) {
        $stV = $pdo->prepare("SELECT kode, nilai FROM kuesioner_lingkungan_nilai WHERE lingkungan_id=?");
        $stV->execute([$lHdr['id']]);
        foreach ($stV->fetchAll() as $r) {
            $nilaiL[$r['kode']] = $r['nilai'];
        }
    }

    $soalL = require dirname(__DIR__) . '/config/kuesioner_lingkungan.php';
    $namaLing = $lHdr['nama_lingkungan'] ?? ('Lingkungan ' . $noLing);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Kuesioner <?= e($namaLing) ?> - Kelurahan <?= e($namaDesa) ?> (<?= $tahun ?>)</title>
        <style>
            @page { size: A4; margin: 1.5cm; }
            body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; color: #000; line-height: 1.4; margin: 0; padding: 0; background: #f3f4f6; }
            .no-print { background: #0f172a; color: #fff; padding: 0.75rem 1.5rem; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 100; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
            .no-print button, .no-print a { background: #2563eb; color: #fff; border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: bold; cursor: pointer; text-decoration: none; font-size: 0.9rem; font-family: sans-serif; display: inline-flex; align-items: center; gap: 0.4rem; }
            .no-print button:hover, .no-print a:hover { background: #1d4ed8; }
            .no-print .btn-green { background: #16a34a; } .no-print .btn-green:hover { background: #15803d; }
            .no-print .btn-gray { background: #475569; } .no-print .btn-gray:hover { background: #334155; }
            .paper { background: #fff; width: 21cm; min-height: 29.7cm; margin: 1.5rem auto; padding: 1.5cm; box-shadow: 0 4px 20px rgba(0,0,0,0.1); box-sizing: border-box; }
            .kop { border-bottom: 3px double #000; text-align: center; padding-bottom: 8px; margin-bottom: 15px; }
            .kop h1 { font-size: 13pt; text-transform: uppercase; margin: 2px 0; font-weight: bold; }
            .kop p { font-size: 10pt; margin: 0; }
            .sec-title { background: #f1f5f9; font-weight: bold; font-size: 10.5pt; padding: 6px 8px; margin-top: 14px; border: 1px solid #cbd5e1; border-left: 4px solid #0284c7; text-transform: uppercase; }
            .sub-title { font-weight: bold; font-style: italic; font-size: 10pt; padding: 4px 8px; background: #fafafa; border-bottom: 1px solid #e2e8f0; }
            table { width: 100%; border-collapse: collapse; margin-top: 4px; font-size: 10pt; }
            th, td { border: 1px solid #cbd5e1; padding: 5px 8px; vertical-align: top; }
            th { background: #e2e8f0; text-align: left; font-weight: bold; }
            .col-no { width: 5%; text-align: center; }
            .col-label { width: 55%; }
            .col-val { width: 40%; font-weight: bold; }
            @media print {
                .no-print { display: none !important; }
                body { background: #fff; }
                .paper { width: 100%; margin: 0; padding: 0; box-shadow: none; }
                .sec-title { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            }
        </style>
    </head>
    <body>
        <div class="no-print">
            <span style="font-weight: bold; font-family: sans-serif;">📄 Pratinjau Dokumen PDF Kuesioner <?= e($namaLing) ?></span>
            <div style="display: flex; gap: 0.5rem;">
                <button onclick="window.print()">🖨️ Cetak / Simpan ke PDF</button>
                <a href="?desa_id=<?=$desaId?>&tahun=<?=$tahun?>&no=<?=$noLing?>&format=ling_excel" class="btn-green">📊 Excel</a>
                <a href="javascript:history.back()" class="btn-gray">← Kembali</a>
            </div>
        </div>

        <div class="paper">
            <div class="kop">
                <h1>KUESIONER POTENSI LINGKUNGAN - <?= e(strtoupper($namaLing)) ?></h1>
                <p>Kelurahan <?= e($namaDesa) ?> · Kecamatan Muaradua · Kab. OKU Selatan · Tahun <?= $tahun ?></p>
                <p style="font-size: 9pt; color: #475569; margin-top: 4px;">Status: <strong><?= e(strtoupper($lHdr['status'] ?? 'DRAFT')) ?></strong></p>
            </div>

            <?php foreach ($soalL as $bagian => $pertanyaan): ?>
                <div class="sec-title"><?= e($bagian) ?></div>
                <table>
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th class="col-label">Pertanyaan / Keterangan</th>
                            <th class="col-val">Jawaban / Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($pertanyaan as $p): ?>
                            <?php if (!empty($p['sub'])): ?>
                                <tr>
                                    <td colspan="3" class="sub-title"><?= e($p['sub']) ?></td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <td class="col-no"><?=$no++?></td>
                                <td class="col-label"><?= e($p['label'] ?? $p['kode']) ?></td>
                                <td class="col-val">
                                    <?php
                                    $val = $nilaiL[$p['kode']] ?? ($p['default'] ?? '');
                                    if ($p['tipe'] === 'checkbox_group' && $val) {
                                        $arr = json_decode($val, true);
                                        if (is_array($arr)) $val = implode(', ', $arr);
                                    }
                                    if ($val === '' || $val === null) {
                                        echo '<span style="color:#aaa;font-weight:normal;font-style:italic;">-</span>';
                                    } else {
                                        echo e($val);
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endforeach; ?>
        </div>

        <script>
            <?php if (isset($_GET['autoprint'])): ?>
                window.onload = function() { window.print(); };
            <?php endif; ?>
        </script>
    </body>
    </html>
    <?php
    exit;
}

http_response_code(400);
die('Format download tidak dikenali.');
