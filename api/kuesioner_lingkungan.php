<?php
/**
 * api/kuesioner_lingkungan.php
 * GET  ?desa_id=&tahun=&no_lingkungan= &#8594; ambil data satu lingkungan
 * POST JSON body                        &#8594; simpan data lingkungan
 * DELETE ?desa_id=&tahun=&no=          &#8594; hapus data satu lingkungan
 */
require_once '../config/db.php';
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED & ~E_USER_WARNING & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    http_response_code(401);
    echo json_encode(['success'=>false,'message'=>'Unauthorized: silakan login terlebih dahulu']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// &#9472;&#9472; GET &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
if ($method === 'GET') {
    $desaId   = (int)($_GET['desa_id'] ?? 0);
    $tahun    = (int)($_GET['tahun']   ?? 0);
    $noLing   = (int)($_GET['no_lingkungan'] ?? 0);
    if (!$desaId || !$tahun || !$noLing) {
        echo json_encode(['success'=>false,'message'=>'Parameter tidak lengkap']);
        exit;
    }
    $st = $pdo->prepare("SELECT * FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=? AND no_lingkungan=? LIMIT 1");
    $st->execute([$desaId, $tahun, $noLing]);
    $header = $st->fetch();
    $nilai  = [];
    if ($header) {
        $stV = $pdo->prepare("SELECT kode, nilai FROM kuesioner_lingkungan_nilai WHERE lingkungan_id=?");
        $stV->execute([$header['id']]);
        foreach ($stV->fetchAll() as $r) $nilai[$r['kode']] = $r['nilai'];
    }
    echo json_encode(['success'=>true,'header'=>$header,'nilai'=>$nilai]);
    exit;
}

// &#9472;&#9472; POST &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
if ($method === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true);
    if (!$body) {
        echo json_encode(['success'=>false,'message'=>'Body JSON tidak valid']);
        exit;
    }
    $desaId   = (int)($body['desa_id']       ?? 0);
    $tahun    = (int)($body['tahun']          ?? 0);
    $noLing   = (int)($body['no_lingkungan']  ?? 0);
    $status   = in_array($body['status'] ?? '', ['draft','selesai']) ? $body['status'] : 'draft';
    $nama     = trim($body['nama_lingkungan'] ?? '');
    $pengisi  = trim($body['pengisi_nama']    ?? '');
    $jabatan  = trim($body['pengisi_jabatan'] ?? '');
    $tanggal  = $body['tanggal_pengisian']    ?? date('Y-m-d');
    $nilai    = $body['nilai'] ?? [];

    if (!$desaId || !$tahun || !$noLing) {
        echo json_encode(['success'=>false,'message'=>'desa_id, tahun, dan no_lingkungan wajib diisi']);
        exit;
    }
    // Validasi: desa_id harus sesuai dengan desa admin yang login
    if ((int)($_SESSION['admin_desa_id'] ?? 0) !== $desaId) {
        http_response_code(403);
        echo json_encode(['success'=>false,'message'=>'Akses ditolak: Anda hanya dapat mengelola data desa Anda sendiri']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Upsert header
        $stH = $pdo->prepare("SELECT id FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=? AND no_lingkungan=? LIMIT 1");
        $stH->execute([$desaId, $tahun, $noLing]);
        $existId = $stH->fetchColumn();

        if ($existId) {
            $pdo->prepare("UPDATE kuesioner_lingkungan SET nama_lingkungan=?,status=?,pengisi_nama=?,pengisi_jabatan=?,tanggal_pengisian=?,updated_at=NOW() WHERE id=?")
                ->execute([$nama,$status,$pengisi,$jabatan,$tanggal,$existId]);
            $lingId = $existId;
        } else {
            // Ambil kuesioner_id utama
            $stK = $pdo->prepare("SELECT id FROM kuesioner WHERE desa_id=? AND tahun=? LIMIT 1");
            $stK->execute([$desaId, $tahun]);
            $kuesionerId = $stK->fetchColumn() ?: null;

            $pdo->prepare("INSERT INTO kuesioner_lingkungan (kuesioner_id,desa_id,tahun,no_lingkungan,nama_lingkungan,status,pengisi_nama,pengisi_jabatan,tanggal_pengisian) VALUES (?,?,?,?,?,?,?,?,?)")
                ->execute([$kuesionerId,$desaId,$tahun,$noLing,$nama,$status,$pengisi,$jabatan,$tanggal]);
            $lingId = (int)$pdo->lastInsertId();
        }

        // Upsert nilai
        $stU = $pdo->prepare("INSERT INTO kuesioner_lingkungan_nilai (lingkungan_id,kode,nilai) VALUES (?,?,?) ON DUPLICATE KEY UPDATE nilai=VALUES(nilai)");
        foreach ($nilai as $kode => $val) {
            $stU->execute([$lingId, $kode, $val]);
        }

        $pdo->commit();
        echo json_encode(['success'=>true,'message'=>'Data lingkungan '.$noLing.' berhasil disimpan!','id'=>$lingId]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success'=>false,'message'=>'Gagal: '.$e->getMessage()]);
    }
    exit;
}

// &#9472;&#9472; DELETE &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
if ($method === 'DELETE') {
    $desaId = (int)($_GET['desa_id'] ?? 0);
    $tahun  = (int)($_GET['tahun']   ?? 0);
    $no     = (int)($_GET['no']      ?? 0);
    if (!$desaId || !$tahun || !$no) {
        echo json_encode(['success'=>false,'message'=>'Parameter tidak lengkap']);
        exit;
    }
    // Validasi: desa_id harus sesuai dengan desa admin yang login
    if ((int)($_SESSION['admin_desa_id'] ?? 0) !== $desaId) {
        http_response_code(403);
        echo json_encode(['success'=>false,'message'=>'Akses ditolak']);
        exit;
    }
    $stD = $pdo->prepare("DELETE FROM kuesioner_lingkungan WHERE desa_id=? AND tahun=? AND no_lingkungan=?");
    $stD->execute([$desaId, $tahun, $no]);
    echo json_encode(['success'=>true,'message'=>'Data lingkungan '.$no.' dihapus']);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Method tidak diizinkan']);
