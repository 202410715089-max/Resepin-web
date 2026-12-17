<?php
// File: dashboard.php
require_once 'config.php';
require_once 'includes/data_resep.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id    = (int) $_SESSION['user_id'];
$user_nama  = $_SESSION['user_nama'] ?? 'Pecinta Kue Nusantara';
$user_email = $_SESSION['user_email'] ?? '';

$id_favorit = [];
if (isset($conn) && $conn instanceof mysqli) {
    $stmt = $conn->prepare("SELECT resep_id FROM favorit WHERE user_id = ? ORDER BY created_at DESC");
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $id_favorit[] = (int) $row['resep_id'];
        }
    }
} elseif (isset($_SESSION['favorit_user'][$user_id])) {
    $id_favorit = $_SESSION['favorit_user'][$user_id];
}

$daftar_favorit = [];
foreach ($resep_indonesia as $r) {
    if (in_array((int) $r['id'], $id_favorit, true)) {
        $daftar_favorit[] = $r;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Akun — Resepin</title>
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
            --shadow-card: 0 6px 20px rgba(59, 35, 20, 0.06);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: var(--font-body); background: var(--bg-page); color: var(--text-main); min-height: 100vh; display: flex; flex-direction: column; }
        h1, h2, h3 { font-family: var(--font-display); color: var(--primary-aren); letter-spacing: -0.01em; }
        a { text-decoration: none; color: inherit; }
        .container { max-width: 1320px; margin: 0 auto; padding: 0 24px; width: 100%; }

        .navbar { background: var(--primary-aren); color: #FFFDF9; border-bottom: 1px solid #4F311E; position: sticky; top: 0; z-index: 100; }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 78px; gap: 16px; }
        .brand { display: flex; align-items: center; gap: 11px; flex-shrink: 0; }
        .brand-logo { width: 42px; height: 42px; background: #52321E; border: 1.5px solid #D9A76A; border-radius: 13px; display: flex; align-items: center; justify-content: center; color: #F6D8A8; }
        .brand-text { white-space: nowrap; }
        .brand-text h1 { font-size: 1.48rem; font-weight: 700; color: #FFFDF9; line-height: 1.1; }
        .brand-text span { font-size: 0.72rem; color: #E8D9C5; display: block; }
        .nav-menu { display: flex; align-items: center; gap: 4px; }
        .nav-item { display: inline-flex; align-items: center; gap: 6px; padding: 8px 13px; border-radius: 50px; font-size: 0.86rem; font-weight: 600; color: #F3E8D8; white-space: nowrap; }
        .nav-item:hover { background: rgba(255, 253, 249, 0.12); color: #FFFDF9; }
        .btn-logout-nav { display: inline-flex; align-items: center; gap: 7px; background: #FEE2E2; border: 1px solid #FECACA; color: #B91C1C; padding: 9px 18px; border-radius: 50px; font-size: 0.86rem; font-weight: 700; white-space: nowrap; transition: all 0.2s; }
        .btn-logout-nav:hover { background: #DC2626; color: #FFFFFF; border-color: #DC2626; }

        .profile-banner { background: linear-gradient(120deg, #F3E8D6 0%, #FAF6EE 58%, #E5F1E8 100%); border: 1px solid var(--border-warm); border-radius: 24px; padding: 30px 34px; margin: 28px 0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; box-shadow: var(--shadow-card); }
        .profile-left { display: flex; align-items: center; gap: 18px; }
        .avatar-circle { width: 68px; height: 68px; border-radius: 50%; background: var(--accent-pandan); color: #FFFDF9; font-family: var(--font-display); font-size: 1.8rem; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 2px solid #C6DFCD; }
        .profile-left h2 { font-size: 1.65rem; font-weight: 700; margin-bottom: 4px; }
        .profile-left p { font-size: 0.9rem; color: var(--text-muted); }
        .profile-actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-pandan { display: inline-flex; align-items: center; gap: 7px; background: var(--accent-pandan); color: #FFFDF9; padding: 11px 22px; border-radius: 50px; font-size: 0.88rem; font-weight: 700; transition: background 0.2s; }
        .btn-pandan:hover { background: var(--accent-pandan-dark); }
        .btn-danger { display: inline-flex; align-items: center; gap: 7px; background: var(--bg-white); border: 1px solid #E5B5B5; color: #B91C1C; padding: 11px 22px; border-radius: 50px; font-size: 0.88rem; font-weight: 700; transition: all 0.2s; }
        .btn-danger:hover { background: #DC2626; color: #FFFDF9; border-color: #DC2626; }

        .section-title { font-size: 1.38rem; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; }
        .grid-resep { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; padding-bottom: 60px; }
        .card { background: var(--bg-white); border: 1px solid var(--border-warm); border-radius: 20px; padding: 14px; box-shadow: var(--shadow-card); display: flex; flex-direction: column; }
        .thumb { position: relative; height: 160px; border-radius: 14px; overflow: hidden; margin-bottom: 12px; background: var(--bg-warm-card); }
        .thumb img { width: 100%; height: 100%; object-fit: cover; }
        .fav-active { position: absolute; top: 10px; right: 10px; width: 32px; height: 32px; border-radius: 50%; background: var(--accent-caramel); color: #FFFDF9; display: flex; align-items: center; justify-content: center; }
        .fav-active:hover { background: var(--accent-caramel-dark); }
        .card h3 { font-size: 1.0rem; font-weight: 700; margin-bottom: 8px; }
        .meta { display: flex; gap: 12px; font-size: 0.8rem; color: var(--text-muted); font-weight: 600; margin-bottom: 12px; }
        .btn-soft { margin-top: auto; display: flex; align-items: center; justify-content: center; gap: 6px; background: var(--bg-warm-soft); border: 1px solid var(--border-warm); color: var(--primary-aren); padding: 9px; border-radius: 50px; font-size: 0.83rem; font-weight: 700; transition: all 0.2s; }
        .btn-soft:hover { background: var(--accent-pandan); color: #FFFDF9; border-color: var(--accent-pandan); }
        .empty-box { background: var(--bg-white); border: 1px solid var(--border-warm); border-radius: 20px; padding: 40px 24px; text-align: center; margin-bottom: 60px; }
        .footer { margin-top: auto; background: var(--primary-aren); color: #FAF6EE; padding: 20px 0; text-align: center; font-size: 0.82rem; }
        @media (max-width: 960px) { .grid-resep { grid-template-columns: repeat(2, 1fr); } .nav-menu { display: none; } }
        @media (max-width: 560px) { .grid-resep { grid-template-columns: 1fr; } }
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
                <a href="favorit.php" class="nav-item"><i data-lucide="heart" size="16"></i> Favorit</a>
                <a href="ai-agent.php" class="nav-item"><i data-lucide="sparkles" size="16"></i> AI Agent</a>
                <a href="tentang.php" class="nav-item"><i data-lucide="info" size="16"></i> Tentang</a>
            </nav>
            <a href="logout.php" class="btn-logout-nav"><i data-lucide="log-out" size="16"></i> Logout</a>
        </div>
    </header>

    <main class="container">
        <section class="profile-banner">
            <div class="profile-left">
                <div class="avatar-circle"><?php echo strtoupper(substr($user_nama, 0, 1)); ?></div>
                <div>
                    <h2>Halo, <?php echo htmlspecialchars($user_nama); ?>!</h2>
                    <p><?php echo htmlspecialchars($user_email); ?> &bull; <?php echo count($daftar_favorit); ?> Resep Favorit Tersimpan</p>
                </div>
            </div>
            <div class="profile-actions">
                <a href="resep.php" class="btn-pandan"><i data-lucide="book-open" size="16"></i> Jelajahi 200 Resep</a>
                <a href="logout.php" class="btn-danger"><i data-lucide="log-out" size="16"></i> Keluar / Logout</a>
            </div>
        </section>

        <h3 class="section-title"><i data-lucide="heart" size="20" color="#C47A36" fill="#C47A36"></i> Koleksi Resep Kue Favorit Saya</h3>

        <?php if (empty($daftar_favorit)): ?>
            <div class="empty-box">
                <p style="color:var(--text-muted); margin-bottom:16px;">Kamu belum menyimpan resep kue favorit. Klik ikon hati pada kartu resep untuk menyimpannya di sini.</p>
                <a href="resep.php" class="btn-pandan">Cari Resep Kue Sekarang</a>
            </div>
        <?php else: ?>
            <div class="grid-resep">
                <?php foreach($daftar_favorit as $r): ?>
                    <article class="card">
                        <div class="thumb">
                            <img src="<?php echo htmlspecialchars($r['gambar']); ?>" alt="<?php echo htmlspecialchars($r['judul']); ?>">
                            <a href="toggle_favorit.php?id=<?php echo $r['id']; ?>" class="fav-active" title="Hapus dari Favorit">
                                <i data-lucide="heart" size="15" fill="#fff"></i>
                            </a>
                        </div>
                        <h3><?php echo htmlspecialchars($r['judul']); ?></h3>
                        <div class="meta">
                            <span><i data-lucide="star" size="14" fill="#F5B82E" color="#F5B82E"></i> <?php echo $r['rating']; ?></span>
                            <span><i data-lucide="clock" size="14"></i> <?php echo $r['waktu']; ?></span>
                        </div>
                        <a href="resep.php?q=<?php echo urlencode($r['judul']); ?>" class="btn-soft">Lihat Resep <i data-lucide="arrow-right" size="14"></i></a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="footer">
        &copy; <?php echo date('Y'); ?> Resepin — Resep dan Panduan Membuat Kue Indonesia
    </footer>
    <script>lucide.createIcons();</script>
</body>
</html>