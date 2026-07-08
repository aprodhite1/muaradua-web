<?php
/**
 * fix_encoding.php — Jalankan dari browser atau CLI untuk memperbaiki
 * encoding emoji/karakter rusak di semua file PHP project.
 *
 * CLI : php fix_encoding.php
 * Web : http://localhost/muaradua-web/fix_encoding.php
 *       (hapus file ini setelah selesai jika akses publik)
 */

function fixFileEncoding(string $file): bool {
    $raw = file_get_contents($file);
    // Hapus BOM jika ada
    if (substr($raw, 0, 3) === "\xEF\xBB\xBF") $raw = substr($raw, 3);
    // Skip jika sudah bersih
    if (!preg_match('/[\x80-\xFF]/', $raw)) return false;

    $fixed = '';
    $len = strlen($raw);
    $i = 0;
    while ($i < $len) {
        $byte = ord($raw[$i]);
        if ($byte < 0x80) {
            $fixed .= $raw[$i]; $i++;
        } elseif ($byte >= 0xC2 && $byte < 0xF8) {
            $seqLen = $byte >= 0xF0 ? 4 : ($byte >= 0xE0 ? 3 : 2);
            if ($i + $seqLen <= $len) {
                $seq = substr($raw, $i, $seqLen);
                $valid = true;
                for ($k = 1; $k < $seqLen; $k++) {
                    if ((ord($seq[$k]) & 0xC0) !== 0x80) { $valid = false; break; }
                }
                if ($valid) {
                    $cp = 0;
                    if ($seqLen === 2) $cp = ((ord($seq[0]) & 0x1F) << 6)  | (ord($seq[1]) & 0x3F);
                    elseif ($seqLen === 3) $cp = ((ord($seq[0]) & 0x0F) << 12) | ((ord($seq[1]) & 0x3F) << 6)  | (ord($seq[2]) & 0x3F);
                    elseif ($seqLen === 4) $cp = ((ord($seq[0]) & 0x07) << 18) | ((ord($seq[1]) & 0x3F) << 12) | ((ord($seq[2]) & 0x3F) << 6) | (ord($seq[3]) & 0x3F);
                    $fixed .= '&#' . $cp . ';';
                    $i += $seqLen;
                } else { $i++; }
            } else { $i++; }
        } else { $i++; }
    }
    file_put_contents($file, $fixed);
    return true;
}

$base  = __DIR__;
$globs = [
    $base . '/muaradua/*/*.php',
    $base . '/api/*.php',
    $base . '/config/*.php',
];

$fixed_files = [];
$clean_files = 0;

foreach ($globs as $pattern) {
    foreach (glob($pattern) as $file) {
        if (fixFileEncoding($file)) {
            $fixed_files[] = str_replace($base . '/', '', $file);
        } else {
            $clean_files++;
        }
    }
}

$isCli = PHP_SAPI === 'cli';
if ($isCli) {
    echo count($fixed_files) . " file diperbaiki, $clean_files file sudah bersih.\n";
    foreach ($fixed_files as $f) echo "  [FIXED] $f\n";
} else {
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Fix Encoding</title>';
    echo '<style>body{font-family:monospace;padding:2rem;}';
    echo '.ok{color:green;}.fix{color:orange;}</style></head><body>';
    echo '<h2>&#9989; Fix Encoding Selesai</h2>';
    echo '<p><strong>' . count($fixed_files) . '</strong> file diperbaiki, <strong>' . $clean_files . '</strong> sudah bersih.</p>';
    if ($fixed_files) {
        echo '<ul>';
        foreach ($fixed_files as $f) echo '<li class="fix">&#9999; ' . htmlspecialchars($f) . '</li>';
        echo '</ul>';
    }
    echo '</body></html>';
}
