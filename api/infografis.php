<?php
/**
 * api/infografis.php
 * GET    ?desa_id=X  → daftar infografis publik
 * POST   { desa_id, judul, kategori, emoji, deskripsi, gambar } → tambah (admin)
 * DELETE ?id=X       → hapus (admin)
 */
error_reporting(0);
ini_set('display_errors', '0');
ob_start();

session_start();
require_once __DIR__ . '/../config/db.php';

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'];

function requireAdmin() {
    if (empty($_SESSION['admin_logged_in'])) {
        if (ob_get_length()) ob_clean();
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Login admin diperlukan.']);
        exit;
    }
}

// GET
if ($method === 'GET') {
    try {
        $desa_id = intval($_GET['desa_id'] ?? 0);
        if (!$desa_id) { 
            if (ob_get_length()) ob_clean();
            echo json_encode(['success' => false, 'message' => 'desa_id wajib.']); 
            exit; 
        }
        $stmt = $pdo->prepare("SELECT * FROM infografis WHERE desa_id = ? ORDER BY created_at DESC");
        $stmt->execute([$desa_id]);
        if (ob_get_length()) ob_clean();
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        exit;
    } catch (Exception $e) {
        if (ob_get_length()) ob_clean();
        echo json_encode(['success' => false, 'message' => 'Gagal mengambil data: ' . $e->getMessage()]);
        exit;
    }
}

// POST
if ($method === 'POST') {
    requireAdmin();
    try {
        // Auto-migration: Tambahkan kolom filename jika belum ada di database
        try {
            $checkCol = $pdo->query("SHOW COLUMNS FROM infografis LIKE 'filename'");
            if ($checkCol && $checkCol->rowCount() === 0) {
                $pdo->exec("ALTER TABLE infografis ADD COLUMN filename VARCHAR(255) NULL AFTER warna_bg");
            }
        } catch (Exception $ex) {}

        // Support both JSON and multipart
        $data      = !empty($_POST) ? $_POST : (json_decode(file_get_contents('php://input'), true) ?: []);
        $desa_id   = intval($_SESSION['admin_desa_id']);
        $judul     = trim($data['judul']     ?? '');
        $kategori  = trim($data['kategori']  ?? '');
        $emoji     = trim($data['emoji']     ?? '📊');
        $deskripsi = trim($data['deskripsi'] ?? '');
        $warna_bg  = trim($data['warna_bg']  ?? '#EEF3FA');

        if (!$judul || !$kategori) { 
            if (ob_get_length()) ob_clean();
            echo json_encode(['success' => false, 'message' => 'Judul dan kategori wajib diisi.']); 
            exit; 
        }

        // Handle gambar upload (opsional)
        $filename = null;
        if (!empty($_FILES['gambar']['name'])) {
            $file  = $_FILES['gambar'];
            $ext   = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allow = ['jpg','jpeg','png','webp'];
            if (!in_array($ext, $allow)) { 
                if (ob_get_length()) ob_clean();
                echo json_encode(['success' => false, 'message' => 'Format gambar tidak didukung (jpg/png/webp)']); 
                exit; 
            }
            if ($file['size'] > 5*1024*1024) { 
                if (ob_get_length()) ob_clean();
                echo json_encode(['success' => false, 'message' => 'Ukuran gambar maks 5MB']); 
                exit; 
            }
            $filename = 'inf_' . time() . '_' . uniqid() . '.' . $ext;
            $uploadDir = dirname(__DIR__) . '/uploads/infografis';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0755, true);
            }
            $dest = $uploadDir . '/' . $filename;
            if (!move_uploaded_file($file['tmp_name'], $dest)) {
                if (ob_get_length()) ob_clean();
                echo json_encode(['success' => false, 'message' => 'Gagal menyimpan gambar di server']); 
                exit;
            }
        }

        // Cek ketersediaan kolom filename
        $hasFilename = false;
        try {
            $checkCol = $pdo->query("SHOW COLUMNS FROM infografis LIKE 'filename'");
            if ($checkCol && $checkCol->rowCount() > 0) {
                $hasFilename = true;
            }
        } catch (Exception $ex) {}

        if ($hasFilename) {
            $stmt = $pdo->prepare("INSERT INTO infografis (desa_id, judul, kategori, emoji, deskripsi, warna_bg, filename) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$desa_id, $judul, $kategori, $emoji, $deskripsi, $warna_bg, $filename]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO infografis (desa_id, judul, kategori, emoji, deskripsi, warna_bg) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$desa_id, $judul, $kategori, $emoji, $deskripsi, $warna_bg]);
        }

        if (ob_get_length()) ob_clean();
        echo json_encode(['success' => true, 'message' => 'Infografis berhasil ditambahkan.', 'id' => $pdo->lastInsertId()]);
        exit;
    } catch (Exception $e) {
        if (ob_get_length()) ob_clean();
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan infografis: ' . $e->getMessage()]);
        exit;
    }
}

// DELETE
if ($method === 'DELETE') {
    requireAdmin();
    try {
        $id = intval($_GET['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT desa_id, filename FROM infografis WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row || intval($row['desa_id']) !== intval($_SESSION['admin_desa_id'])) {
            if (ob_get_length()) ob_clean();
            http_response_code(403); 
            echo json_encode(['success' => false, 'message' => 'Akses ditolak.']); 
            exit;
        }
        if (!empty($row['filename'])) {
            $imgPath = dirname(__DIR__) . '/uploads/infografis/' . $row['filename'];
            if (file_exists($imgPath)) @unlink($imgPath);
        }
        $pdo->prepare("DELETE FROM infografis WHERE id = ?")->execute([$id]);
        if (ob_get_length()) ob_clean();
        echo json_encode(['success' => true, 'message' => 'Infografis berhasil dihapus.']);
        exit;
    } catch (Exception $e) {
        if (ob_get_length()) ob_clean();
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus: ' . $e->getMessage()]);
        exit;
    }
}

if (ob_get_length()) ob_clean();
echo json_encode(['success' => false, 'message' => 'Method tidak didukung.']);
