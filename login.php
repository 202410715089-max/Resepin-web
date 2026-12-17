<?php
// File: login.php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika sudah login, langsung arahkan ke beranda
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Deteksi variabel koneksi MySQL dari config.php
$db_conn = null;
foreach (['conn', 'koneksi', 'db', 'mysqli', 'link'] as $var_name) {
    if (isset($$var_name) && $$var_name instanceof mysqli) {
        $db_conn = $$var_name;
        break;
    }
}
if (!$db_conn) {
    $db_conn = @new mysqli('sql112.infinityfree.com', 'if0_43704992', 'rianshinta1234', 'if0_43704992_resepin');
}

// Pastikan tabel users ada
if ($db_conn && !$db_conn->connect_error) {
    $db_conn->query("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        email VARCHAR(120) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

$error = '';
if (isset($_GET['pesan']) && $_GET['pesan'] === 'wajib_login') {
    $error = "Silakan masuk ke akun Resepin terlebih dahulu untuk menyimpan resep kue favoritmu.";
} elseif (!empty($_SESSION['flash_error'])) {
    $error = $_SESSION['flash_error'];
    unset($_SESSION['flash_error']);
}

$sukses = '';
if (isset($_GET['daftar']) && $_GET['daftar'] === 'berhasil') {
    $sukses = "Pendaftaran berhasil! Silakan masuk dengan email dan kata sandi kamu.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Alamat email dan kata sandi wajib diisi.";
    } elseif (!$db_conn || $db_conn->connect_error) {
        $error = "Koneksi database MySQL gagal. Periksa konfigurasi database di config.php.";
    } else {
        $stmt = $db_conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($user = $res->fetch_assoc()) {
                $hash_db = $user['password'] ?? ($user['sandi'] ?? '');
                if (password_verify($password, $hash_db) || $password === $hash_db) {
                    $_SESSION['user_id']    = $user['id'];
                    $_SESSION['user_nama']  = $user['nama'] ?? ($user['username'] ?? ($user['nama_lengkap'] ?? 'Pecinta Kue'));
                    $_SESSION['user_email'] = $user['email'];
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Kata sandi salah. Silakan periksa kembali kata sandi kamu.";
                }
            } else {
                $error = "Email belum terdaftar. Silakan klik 'Daftar di sini' terlebih dahulu.";
            }
            $stmt->close();
        } else {
            $error = "Terjadi kesalahan struktur tabel database: " . $db_conn->error;
        }
    }
}

// Foto aneka ragam kue tradisional Indonesia (sama seperti di tentang.php)
$foto_kue_indonesia = 'https://www.unileverfoodsolutions.co.id/id/inspirasi-chef/ragam-selera-di-restoran-indonesia/pilihan-jajanan-tradisional-yang-unik-dan-memikat-hati/jcr:content/parsys/content-aside-footer/textimage/image.transform/jpeg-optimized/image.1791971101784.jpg';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun — Resepin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --bg-page: #FAF6EE;
            --bg-white: #FFFDF9;
            --bg-warm-soft: #F2EAD9;
            --bg-warm-card: #F6EFE2;
            --bg-pandan-soft: #E5F1E8;
            --primary-aren: #3B2314;
            --primary-cocoa: #5B3822;
            --accent-pandan: #2E6F40;
            --accent-pandan-dark: #225430;
            --accent-caramel: #C47A36;
            --accent-caramel-dark: #9C571B;
            --text-main: #2A190E;
            --text-muted: #685242;
            --border-warm: #E3D5C1;
            --font-display: 'Playfair Display', Georgia, serif;
            --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --shadow-card: 0 14px 36px rgba(59, 35, 20, 0.10);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: var(--font-body); background: var(--bg-page); color: var(--text-main); min-height: 100vh; display: flex; flex-direction: column; }
        h1, h2, h3 { font-family: var(--font-display); color: var(--primary-aren); letter-spacing: -0.01em; }
        a { text-decoration: none; color: inherit; }
        .container { max-width: 1320px; margin: 0 auto; padding: 0 24px; width: 100%; }

        .navbar { background: var(--primary-aren); color: #FFFDF9; border-bottom: 1px solid #4F311E; }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 76px; gap: 16px; }
        .brand { display: flex; align-items: center; gap: 11px; flex-shrink: 0; }
        .brand-logo { width: 42px; height: 42px; background: #52321E; border: 1.5px solid #D9A76A; border-radius: 13px; display: flex; align-items: center; justify-content: center; color: #F6D8A8; }
        .brand-text { white-space: nowrap; }
        .brand-text h1 { font-size: 1.48rem; font-weight: 700; color: #FFFDF9; line-height: 1.1; }
        .brand-text span { font-size: 0.72rem; color: #E8D9C5; display: block; }
        .nav-menu { display: flex; align-items: center; gap: 6px; }
        .nav-item { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 50px; font-size: 0.86rem; font-weight: 600; color: #F3E8D8; white-space: nowrap; }
        .nav-item:hover { background: rgba(255, 253, 249, 0.12); color: #FFFDF9; }
        .btn-register-nav { display: inline-flex; align-items: center; gap: 7px; background: var(--accent-pandan); border: 1px solid var(--accent-pandan); color: #FFFDF9; padding: 9px 18px; border-radius: 50px; font-size: 0.86rem; font-weight: 700; white-space: nowrap; transition: background 0.2s; }
        .btn-register-nav:hover { background: var(--accent-pandan-dark); border-color: var(--accent-pandan-dark); }

        .auth-wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
        .auth-card { background: var(--bg-white); border: 1px solid var(--border-warm); border-radius: 26px; max-width: 880px; width: 100%; display: grid; grid-template-columns: 0.92fr 1.08fr; overflow: hidden; box-shadow: var(--shadow-card); }
        .auth-visual { position: relative; min-height: 450px; background: var(--primary-aren); }
        .auth-visual img { width: 100%; height: 100%; object-fit: cover; image-rendering: auto; display: block; }
        .auth-visual-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(42, 25, 14, 0.90) 0%, rgba(42, 25, 14, 0.30) 55%, rgba(42, 25, 14, 0.06) 100%); display: flex; flex-direction: column; justify-content: flex-end; padding: 30px 26px; color: #FFFDF9; }
        .visual-pill { display: inline-flex; align-items: center; gap: 6px; background: var(--bg-pandan-soft); color: var(--accent-pandan-dark); border: 1px solid #C6DFCD; padding: 6px 14px; border-radius: 50px; font-size: 0.78rem; font-weight: 700; width: fit-content; margin-bottom: 12px; }
        .visual-pill i { color: var(--accent-pandan-dark); }
        .auth-visual-overlay h3 { font-size: 1.48rem; font-weight: 700; color: #FFFDF9; line-height: 1.25; margin-bottom: 8px; }
        .auth-visual-overlay p { font-size: 0.83rem; color: rgba(255, 253, 249, 0.88); line-height: 1.5; }

        .auth-form-box { padding: 42px 40px; display: flex; flex-direction: column; justify-content: center; }
        .auth-form-box h2 { font-size: 1.78rem; font-weight: 700; margin-bottom: 6px; }
        .auth-sub { font-size: 0.88rem; color: var(--text-muted); margin-bottom: 22px; }
        .alert-error { background: #FDE8EC; border: 1px solid #F5B7C5; color: #A82846; padding: 11px 14px; border-radius: 12px; font-size: 0.83rem; font-weight: 600; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; }
        .alert-ok { background: var(--bg-pandan-soft); border: 1px solid #B7DEC2; color: var(--accent-pandan-dark); padding: 11px 14px; border-radius: 12px; font-size: 0.83rem; font-weight: 600; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 0.84rem; font-weight: 700; margin-bottom: 7px; color: var(--primary-aren); }
        .input-wrap { display: flex; align-items: center; gap: 10px; background: var(--bg-page); border: 1px solid var(--border-warm); border-radius: 14px; padding: 11px 14px; }
        .input-wrap:focus-within { border-color: var(--accent-pandan); background: var(--bg-white); }
        .input-wrap i { color: var(--text-muted); flex-shrink: 0; }
        .input-wrap input { border: none; background: transparent; outline: none; font-family: var(--font-body); font-size: 0.9rem; color: var(--text-main); width: 100%; }
        .toggle-pass { border: none; background: transparent; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; }
        .btn-submit { margin-top: 8px; width: 100%; background: var(--accent-pandan); color: #FFFDF9; border: none; padding: 13px 20px; border-radius: 50px; font-family: var(--font-body); font-size: 0.95rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 6px 16px rgba(46, 111, 64, 0.22); transition: background 0.2s; }
        .btn-submit:hover { background: var(--accent-pandan-dark); }
        .auth-switch { text-align: center; margin-top: 20px; font-size: 0.85rem; color: var(--text-muted); }
        .auth-switch a { color: var(--accent-caramel-dark); font-weight: 700; }

        .footer { background: var(--primary-aren); color: #FAF6EE; padding: 20px 0; }
        .footer-inner { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; }
        .footer-brand { display: flex; align-items: center; gap: 10px; }
        .footer-brand strong { font-family: var(--font-display); font-size: 1.28rem; display: block; line-height: 1.1; }
        .footer-brand small { font-size: 0.72rem; color: #E5D3BE; }
        .footer-copy { font-size: 0.8rem; color: #E8D9C5; }
        @media (max-width: 820px) { .nav-menu { display: none; } .auth-card { grid-template-columns: 1fr; } .auth-visual { min-height: 240px; } }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container nav-inner">
            <a href="index.php" class="brand">
                <div class="brand-logo"><i data-lucide="cake-slice" size="24"></i></div>
                <div class="brand-text">
                    <h1>Resepin</h1>
                    <span>Resep &amp; Panduan Kue Indonesia</span>
                </div>
            </a>
            <nav class="nav-menu">
                <a href="index.php" class="nav-item"><i data-lucide="home" size="16"></i> Beranda</a>
                <a href="resep.php" class="nav-item"><i data-lucide="book-open" size="16"></i> Resep</a>
                <a href="panduan.php" class="nav-item"><i data-lucide="graduation-cap" size="16"></i> Panduan</a>
                <a href="ai-agent.php" class="nav-item"><i data-lucide="sparkles" size="16"></i> AI Agent</a>
                <a href="tentang.php" class="nav-item"><i data-lucide="info" size="16"></i> Tentang</a>
            </nav>
            <a href="register.php" class="btn-register-nav"><i data-lucide="user-plus" size="16"></i> Daftar Akun</a>
        </div>
    </header>

    <main class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-visual">
                <img src="<?php echo htmlspecialchars($foto_kue_indonesia); ?>" alt="Aneka Ragam Kue Tradisional Indonesia">
                <div class="auth-visual-overlay">
                    <div class="visual-pill"><i data-lucide="heart" size="14" fill="#2E6F40"></i> Dapur Kue Nusantara</div>
                    <h3>Simpan Resep Kue Favoritmu</h3>
                    <p>Masuk untuk menyimpan koleksi resep kue tradisional maupun modern Indonesia dan mengakses riwayat konsultasi AI Agent.</p>
                </div>
            </div>

            <div class="auth-form-box">
                <h2>Selamat Datang Kembali</h2>
                <p class="auth-sub">Silakan masuk menggunakan email dan kata sandi akun Resepin kamu.</p>

                <?php if ($sukses !== ''): ?>
                    <div class="alert-ok"><i data-lucide="check-circle" size="18"></i><span><?php echo htmlspecialchars($sukses); ?></span></div>
                <?php endif; ?>

                <?php if ($error !== ''): ?>
                    <div class="alert-error"><i data-lucide="alert-circle" size="18"></i><span><?php echo htmlspecialchars($error); ?></span></div>
                <?php endif; ?>

                <form method="POST" action="login.php">
                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <div class="input-wrap">
                            <i data-lucide="mail" size="18"></i>
                            <input type="email" id="email" name="email" placeholder="nama@email.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi</label>
                        <div class="input-wrap">
                            <i data-lucide="lock" size="18"></i>
                            <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                            <button type="button" class="toggle-pass" onclick="toggleSandi()"><i data-lucide="eye" size="18"></i></button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">Masuk Sekarang <i data-lucide="arrow-right" size="18"></i></button>
                </form>

                <div class="auth-switch">Belum punya akun Resepin? <a href="register.php">Daftar di sini</a></div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <i data-lucide="cake-slice" size="26" color="#EED7BE"></i>
                <div><strong>Resepin</strong><small>Resep dan Panduan Membuat Kue Indonesia</small></div>
            </div>
            <div class="footer-copy">&copy; <?php echo date('Y'); ?> Resepin — Data resep dirujuk dari sumber terpercaya di halaman Tentang.</div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
        function toggleSandi() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>