<?php
// File: logout.php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika belum login, langsung arahkan ke login.php
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_nama  = $_SESSION['user_nama'] ?? 'Pecinta Kue Nusantara';
$user_email = $_SESSION['user_email'] ?? '';

// Proses logout hanya jika pengguna menekan tombol konfirmasi (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['konfirmasi_logout'])) {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Keluar Akun — Resepin</title>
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
            --shadow-card: 0 14px 36px rgba(59, 35, 20, 0.09);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body);
            background: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2 {
            font-family: var(--font-display);
            color: var(--primary-aren);
            letter-spacing: -0.01em;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            max-width: 1320px;
            margin: 0 auto;
            padding: 0 24px;
            width: 100%;
        }

        /* ================= NAVBAR ================= */
        .navbar {
            background: var(--primary-aren);
            color: #FFFDF9;
            border-bottom: 1px solid #4F311E;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 76px;
            gap: 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            background: #52321E;
            border: 1.5px solid #D9A76A;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #F6D8A8;
        }

        .brand-text h1 {
            font-size: 1.48rem;
            font-weight: 700;
            color: #FFFDF9;
            line-height: 1.1;
        }

        .brand-text span {
            font-size: 0.72rem;
            color: #E8D9C5;
            display: block;
        }

        .btn-back-nav {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--accent-pandan);
            color: #FFFDF9;
            padding: 9px 18px;
            border-radius: 50px;
            font-size: 0.86rem;
            font-weight: 700;
            transition: background 0.2s;
        }

        .btn-back-nav:hover {
            background: var(--accent-pandan-dark);
        }

        /* ================= KONFIRMASI CARD ================= */
        .confirm-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .confirm-card {
            background: var(--bg-white);
            border: 1px solid var(--border-warm);
            border-radius: 26px;
            max-width: 490px;
            width: 100%;
            padding: 38px 34px;
            text-align: center;
            box-shadow: var(--shadow-card);
        }

        .confirm-icon {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: var(--bg-warm-soft);
            border: 1.5px solid var(--accent-caramel);
            color: var(--accent-caramel-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
        }

        .confirm-card h2 {
            font-size: 1.72rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .confirm-desc {
            font-size: 0.92rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .account-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-warm-card);
            border: 1px solid var(--border-warm);
            border-radius: 50px;
            padding: 8px 16px;
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--primary-aren);
            margin-bottom: 26px;
            max-width: 100%;
        }

        .account-chip span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .confirm-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: var(--accent-pandan);
            color: #FFFDF9;
            padding: 12px 22px;
            border-radius: 50px;
            font-family: var(--font-body);
            font-size: 0.9rem;
            font-weight: 700;
            transition: background 0.2s;
        }

        .btn-cancel:hover {
            background: var(--accent-pandan-dark);
        }

        .btn-logout-confirm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #FDE8EC;
            border: 1px solid #F3B6C2;
            color: #A82846;
            padding: 12px 22px;
            border-radius: 50px;
            font-family: var(--font-body);
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-logout-confirm:hover {
            background: #B91C1C;
            border-color: #B91C1C;
            color: #FFFDF9;
        }

        /* ================= FOOTER ================= */
        .footer {
            background: var(--primary-aren);
            color: #FAF6EE;
            padding: 20px 0;
            text-align: center;
            font-size: 0.82rem;
        }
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
            <a href="dashboard.php" class="btn-back-nav">
                <i data-lucide="arrow-left" size="16"></i> Kembali ke Dashboard
            </a>
        </div>
    </header>

    <main class="confirm-wrapper">
        <div class="confirm-card">
            <div class="confirm-icon">
                <i data-lucide="log-out" size="30"></i>
            </div>
            <h2>Yakin Mau Keluar dari Akun?</h2>
            <p class="confirm-desc">
                Kamu akan keluar dari sesi akun Resepin saat ini. Resep favorit yang sudah tersimpan tetap aman dan bisa kamu lihat lagi setelah login kembali.
            </p>

            <div class="account-chip">
                <i data-lucide="user-check" size="16" color="#2E6F40"></i>
                <span>
                    <?php echo htmlspecialchars($user_nama); ?>
                    <?php if ($user_email !== ''): ?>
                        &bull; <?php echo htmlspecialchars($user_email); ?>
                    <?php endif; ?>
                </span>
            </div>

            <form method="POST" action="logout.php" class="confirm-actions">
                <a href="dashboard.php" class="btn-cancel">
                    <i data-lucide="x" size="17"></i> Batal, Tetap Masuk
                </a>
                <button type="submit" name="konfirmasi_logout" value="1" class="btn-logout-confirm">
                    <i data-lucide="log-out" size="17"></i> Ya, Keluar dari Akun
                </button>
            </form>
        </div>
    </main>

    <footer class="footer">
        &copy; <?php echo date('Y'); ?> Resepin — Resep dan Panduan Membuat Kue Indonesia
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>