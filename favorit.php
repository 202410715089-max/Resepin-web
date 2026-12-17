<?php
// File: favorit.php
require_once 'config.php';
require_once 'includes/data_resep.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$sudah_login = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$daftar_favorit = [];

if ($sudah_login) {
    $user_id = (int) $_SESSION['user_id'];
    $id_favorit = [];

    if (isset($conn) && $conn instanceof mysqli) {
        $conn->query("CREATE TABLE IF NOT EXISTS favorit (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            resep_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unik_user_resep (user_id, resep_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $stmt = $conn->prepare("SELECT resep_id FROM favorit WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $id_favorit[] = (int) $row['resep_id'];
        }
    } elseif (isset($_SESSION['favorit_user'][$user_id])) {
        $id_favorit = $_SESSION['favorit_user'][$user_id];
    }

    // Cocokkan ID favorit dengan 200 data resep
    foreach ($resep_indonesia as $r) {
        if (in_array((int) $r['id'], $id_favorit, true)) {
            $daftar_favorit[] = $r;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Favorit Saya — Resepin</title>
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
            --shadow-card: 0 4px 14px rgba(59, 35, 20, 0.05);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: var(--font-body); background: var(--bg-page); color: var(--text-main); }
        h1, h2, h3 { font-family: var(--font-display); color: var(--primary-aren); letter-spacing: -0.01em; }
        a { text-decoration: none; color: inherit; }
        .container { max-width: 1320px; margin: 0 auto; padding: 0 24px; }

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
        .nav-item.active { background: var(--accent-pandan); color: #FFFDF9; }
        .btn-login { display: inline-flex; align-items: center; gap: 7px; background: var(--accent-pandan); color: #FFFDF9; padding: 9px 18px; border-radius: 50px; font-size: 0.86rem; font-weight: 600; white-space: nowrap; }
        .btn-login:hover { background: var(--accent-pandan-dark); }

        .header-box { background: linear-gradient(120deg, #F3E8D6 0%, #FAF6EE 58%, #E5F1E8 100%); border-bottom: 1px solid var(--border-warm); padding: 36px 0; margin-bottom: 32px; }
        .header-box h2 { font-size: 2rem; font-weight: 700; margin-bottom: 6px; }
        .header-box p { color: var(--text-muted); font-size: 0.95rem; }

        .empty-state {
            background: var(--bg-white); border: 1px solid var(--border-warm); border-radius: 24px;
            padding: 56px 24px; text-align: center; max-width: 540px; margin: 20px auto 60px; box-shadow: var(--shadow-card);
        }
        .empty-icon {
            width: 74px; height: 74px; border-radius: 50%; background: var(--bg-pandan-soft); border: 1px solid #C6DFCD; color: var(--accent-pandan-dark);
            display: flex; align-items: center; justify-content: center; margin: 0 auto 18px;
        }
        .empty-state h3 { font-size: 1.48rem; font-weight: 700; margin-bottom: 8px; }
        .empty-state p { color: var(--text-muted); font-size: 0.92rem; margin-bottom: 24px; }
        .btn-primary { display: inline-flex; align-items: center; gap: 8px; background: var(--accent-pandan); color: #FFFDF9; padding: 12px 26px; border-radius: 50px; font-weight: 700; font-size: 0.92rem; }
        .btn-primary:hover { background: var(--accent-pandan-dark); }

        .grid-resep { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; padding-bottom: 60px; }
        .card { background: var(--bg-white); border: 1px solid var(--border-warm); border-radius: 20px; padding: 14px; box-shadow: var(--shadow-card); display: flex; flex-direction: column; }
        .thumb { position: relative; height: 165px; border-radius: 14px; overflow: hidden; margin-bottom: 12px; background: var(--bg-warm-card); }
        .thumb img { width: 100%; height: 100%; object-fit: cover; }
        .fav-active {
            position: absolute; top: 10px; right: 10px; width: 34px; height: 34px; border-radius: 50%;
            background: var(--accent-caramel); color: #FFFDF9; display: flex; align-items: center; justify-content: center;
        }
        .fav-active:hover { background: var(--accent-caramel-dark); }
        .card h3 { font-size: 1.02rem; font-weight: 700; margin-bottom: 8px; }
        .meta { display: flex; gap: 12px; font-size: 0.82rem; color: var(--text-muted); font-weight: 600; margin-bottom: 14px; }
        .btn-soft { margin-top: auto; display: flex; align-items: center; justify-content: center; gap: 6px; background: var(--bg-warm-soft); border: 1px solid var(--border-warm); color: var(--primary-aren); padding: 10px; border-radius: 50px; font-size: 0.85rem; font-weight: 700; }
        .btn-soft:hover { background: var(--accent-pandan); color: #FFFDF9; border-color: var(--accent-pandan); }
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
                <a href="favorit.php" class="nav-item active"><i data-lucide="heart" size="16"></i> Favorit</a>
                <a href="ai-agent.php" class="nav-item"><i data-lucide="sparkles" size="16"></i> AI Agent</a>
                <a href="tentang.php" class="nav-item"><i data-lucide="info" size="16"></i> Tentang</a>
            </nav>
            <?php if($sudah_login): ?>
                <a href="dashboard.php" class="btn-login"><i data-lucide="user" size="16"></i> Dashboard</a>
            <?php else: ?>
                <a href="login.php" class="btn-login"><i data-lucide="user" size="16"></i> Login</a>
            <?php endif; ?>
        </div>
    </header>

    <section class="header-box">
        <div class="container">
            <h2>Resep Kue Favorit Saya</h2>
            <p>Kumpulan resep kue Indonesia pilihan yang sudah kamu simpan ke akunmu.</p>
        </div>
    </section>

    <main class="container">
        <?php if(!$sudah_login): ?>
            <div class="empty-state">
                <div class="empty-icon"><i data-lucide="lock" size="34"></i></div>
                <h3>Login Diperlukan</h3>
                <p>Kamu belum login. Silakan masuk ke akun Resepin terlebih dahulu agar bisa menyimpan dan melihat daftar resep kue favoritmu.</p>
                <a href="login.php" class="btn-primary"><i data-lucide="log-in" size="18"></i> Login Sekarang</a>
            </div>
        <?php elseif(empty($daftar_favorit)): ?>
            <div class="empty-state">
                <div class="empty-icon"><i data-lucide="heart" size="34"></i></div>
                <h3>Belum Ada Resep Favorit</h3>
                <p>Klik ikon hati pada kartu resep kue Indonesia mana saja untuk menyimpannya di sini.</p>
                <a href="resep.php" class="btn-primary"><i data-lucide="book-open" size="18"></i> Jelajahi 200 Resep</a>
            </div>
        <?php else: ?>
            <div class="grid-resep">
                <?php foreach($daftar_favorit as $r): ?>
                    <article class="card">
                        <div class="thumb">
                            <img src="<?php echo htmlspecialchars($r['gambar']); ?>" alt="<?php echo htmlspecialchars($r['judul']); ?>">
                            <a href="toggle_favorit.php?id=<?php echo $r['id']; ?>" class="fav-active" title="Hapus dari Favorit">
                                <i data-lucide="heart" size="16" fill="#fff"></i>
                            </a>
                        </div>
                        <h3><?php echo htmlspecialchars($r['judul']); ?></h3>
                        <div class="meta">
                            <span><i data-lucide="star" size="14" fill="#F5B82E" color="#F5B82E"></i> <?php echo $r['rating']; ?></span>
                            <span><i data-lucide="clock" size="14"></i> <?php echo $r['waktu']; ?></span>
                        </div>
                        <a href="resep.php?q=<?php echo urlencode($r['judul']); ?>" class="btn-soft">Lihat Resep <i data-lucide="arrow-right" size="15"></i></a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>