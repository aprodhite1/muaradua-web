<?php
/**
 * api/info_desa.php — Simpan info desa (nama lurah, RT, penduduk, luas, bg)
 * POST multipart → update tabel desa
 */
error_reporting(0);
ini_set('display_errors', '0');
ob_start();

require_once '../config/db.php';
session_start();

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (empty($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['success'=>false,'message'=>'Unauthorized']);
    exit;
}

$desaAdminId = (int)($_SESSION['admin_desa_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'message'=>'Method tidak diizinkan']); exit;
}

$desaId          = (int)($_POST['desa_id'] ?? 0);
$namaLurah       = trim($_POST['nama_lurah']      ?? '');
$jumlahRt        = (int)($_POST['jumlah_rt']       ?? 0);
$jumlahLingkungan= (int)($_POST['jumlah_lingkungan']?? 0);
$jumlahPenduduk  = (int)($_POST['jumlah_penduduk'] ?? 0);
$luasWilayah     = (float)($_POST['luas_wilayah']  ?? 0);

if ($desaAdminId !== $desaId) {
    http_response_code(403); echo json_encode(['success'=>false,'message'=>'Akses ditolak']); exit;
}

// Handle background upload
$bgFilename = null;
if (!empty($_FILES['foto_background']['name'])) {
    $file  = $_FILES['foto_background'];
    $ext   = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allow = ['jpg','jpeg','png','webp'];
    if (!in_array($ext, $allow)) {
        echo json_encode(['success'=>false,'message'=>'Format foto tidak didukung']); exit;
    }
    if ($file['size'] > 8*1024*1024) {
        echo json_encode(['success'=>false,'message'=>'Ukuran foto maks 8MB']); exit;
    }
    // Hapus background lama
    $old = $pdo->prepare("SELECT foto_background FROM desa WHERE id=? LIMIT 1");
    $old->execute([$desaId]);
    $oldFoto = $old->fetchColumn();
    if ($oldFoto) {
        $oldPath = dirname(__DIR__) . '/uploads/background/' . $oldFoto;
        if (file_exists($oldPath)) unlink($oldPath);
    }
    $bgFilename = 'bg_' . $desaId . '_' . time() . '.' . $ext;
    $dest = dirname(__DIR__) . '/uploads/background/' . $bgFilename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        echo json_encode(['success'=>false,'message'=>'Gagal upload background']); exit;
    }
}

// Build UPDATE
if ($bgFilename) {
    $st = $pdo->prepare("UPDATE desa SET nama_lurah=?,jumlah_rt=?,jumlah_lingkungan=?,jumlah_penduduk=?,luas_wilayah=?,foto_background=? WHERE id=?");
    $st->execute([$namaLurah,$jumlahRt,$jumlahLingkungan,$jumlahPenduduk,$luasWilayah,$bgFilename,$desaId]);
} else {
    $st = $pdo->prepare("UPDATE desa SET nama_lurah=?,jumlah_rt=?,jumlah_lingkungan=?,jumlah_penduduk=?,luas_wilayah=? WHERE id=?");
    $st->execute([$namaLurah,$jumlahRt,$jumlahLingkungan,$jumlahPenduduk,$luasWilayah,$desaId]);
}

echo json_encode(['success'=>true,'message'=>'Informasi desa berhasil disimpan!']);
