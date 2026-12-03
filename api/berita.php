<?php
/**
 * api/berita.php — CRUD Berita Desa (dengan upload foto)
 * GET    ?desa_id=  → list berita
 * POST   multipart  → tambah berita (foto upload)
 * DELETE ?id=       → hapus berita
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
$method = $_SERVER['REQUEST_METHOD'];

// &#9472;&#9472; GET &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
if ($method === 'GET') {
    $desaId = (int)($_GET['desa_id'] ?? $desaAdminId);
    $st = $pdo->prepare("SELECT * FROM berita WHERE desa_id=? ORDER BY tanggal DESC, id DESC");
    $st->execute([$desaId]);
    echo json_encode(['success'=>true,'data'=>$st->fetchAll()]);
    exit;
}

// &#9472;&#9472; POST &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
if ($method === 'POST') {
    $desaId  = (int)($_POST['desa_id'] ?? $desaAdminId);
    $judul   = trim($_POST['judul'] ?? '');
    $isi     = trim($_POST['isi'] ?? '');
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');

    if ($desaAdminId !== $desaId) {
        http_response_code(403); echo json_encode(['success'=>false,'message'=>'Akses ditolak']); exit;
    }
    if (!$judul) { echo json_encode(['success'=>false,'message'=>'Judul wajib diisi']); exit; }

    // Handle foto upload
    $filename = null;
    if (!empty($_FILES['foto']['name'])) {
        $file  = $_FILES['foto'];
        $ext   = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allow = ['jpg','jpeg','png','webp'];
        if (!in_array($ext, $allow)) {
            echo json_encode(['success'=>false,'message'=>'Format foto tidak didukung (jpg/png/webp)']); exit;
        }
        if ($file['size'] > 5*1024*1024) {
            echo json_encode(['success'=>false,'message'=>'Ukuran foto maks 5MB']); exit;
        }
        $filename = 'berita_' . time() . '_' . uniqid() . '.' . $ext;
        $dest     = dirname(__DIR__) . '/uploads/berita/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            echo json_encode(['success'=>false,'message'=>'Gagal upload foto']); exit;
        }
    }

    $st = $pdo->prepare("INSERT INTO berita (desa_id,judul,isi,foto,tanggal) VALUES (?,?,?,?,?)");
    $st->execute([$desaId, $judul, $isi, $filename, $tanggal]);
    echo json_encode(['success'=>true,'message'=>'Berita berhasil ditambahkan!','id'=>$pdo->lastInsertId()]);
    exit;
}

// &#9472;&#9472; DELETE &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
if ($method === 'DELETE') {
    $id = (int)($_GET['id'] ?? 0);
    // Ambil foto untuk dihapus
    $st = $pdo->prepare("SELECT foto, desa_id FROM berita WHERE id=? LIMIT 1");
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row || (int)$row['desa_id'] !== $desaAdminId) {
        http_response_code(403); echo json_encode(['success'=>false,'message'=>'Akses ditolak']); exit;
    }
    // Hapus file foto jika ada
    if ($row['foto']) {
        $fpath = dirname(__DIR__) . '/uploads/berita/' . $row['foto'];
        if (file_exists($fpath)) unlink($fpath);
    }
    $pdo->prepare("DELETE FROM berita WHERE id=?")->execute([$id]);
    echo json_encode(['success'=>true,'message'=>'Berita dihapus']);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Method tidak diizinkan']);
