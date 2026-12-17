<?php
// File: toggle_favorit.php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Cek apakah user sudah login. Jika belum, JANGAN simpan favorit dan arahkan ke login.php
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    $_SESSION['flash_error'] = "Silakan login terlebih dahulu untuk menyimpan resep ke menu Favorit.";

    // Jika dipanggil lewat fetch/AJAX
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'unauthenticated', 'redirect' => 'login.php']);
        exit;
    }

    header("Location: login.php?pesan=wajib_login");
    exit;
}

$user_id  = (int) $_SESSION['user_id'];
$resep_id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['id']) ? (int) $_POST['id'] : 0);

if ($resep_id > 0) {
    // Pastikan tabel favorit tersedia di database
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->query("CREATE TABLE IF NOT EXISTS favorit (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            resep_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unik_user_resep (user_id, resep_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Cek apakah resep sudah ada di daftar favorit user ini
        $cek = $conn->prepare("SELECT id FROM favorit WHERE user_id = ? AND resep_id = ?");
        $cek->bind_param("ii", $user_id, $resep_id);
        $cek->execute();
        $hasil = $cek->get_result();

        if ($hasil->num_rows > 0) {
            // Hapus dari favorit jika diklik ulang
            $hapus = $conn->prepare("DELETE FROM favorit WHERE user_id = ? AND resep_id = ?");
            $hapus->bind_param("ii", $user_id, $resep_id);
            $hapus->execute();
            $aksi = 'removed';
        } else {
            // Tambahkan ke favorit
            $tambah = $conn->prepare("INSERT INTO favorit (user_id, resep_id) VALUES (?, ?)");
            $tambah->bind_param("ii", $user_id, $resep_id);
            $tambah->execute();
            $aksi = 'added';
        }
    } else {
        // Cadangan berbasis session per akun jika koneksi DB tidak dipakai
        if (!isset($_SESSION['favorit_user'][$user_id])) {
            $_SESSION['favorit_user'][$user_id] = [];
        }
        $key = array_search($resep_id, $_SESSION['favorit_user'][$user_id]);
        if ($key !== false) {
            unset($_SESSION['favorit_user'][$user_id][$key]);
            $aksi = 'removed';
        } else {
            $_SESSION['favorit_user'][$user_id][] = $resep_id;
            $aksi = 'added';
        }
    }
}

// Jika dipanggil lewat AJAX
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'action' => $aksi ?? 'none']);
    exit;
}

// Kembalikan langsung ke halaman asal (resep.php, index.php, atau favorit.php) tanpa layar JSON
$kembali = !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'resep.php';
header("Location: " . $kembali);
exit;
?>