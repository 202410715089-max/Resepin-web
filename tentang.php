<?php
require_once 'config.php';
require_once 'includes/data_resep.php';

// Daftar sumber data rujukan resep kue Indonesia (otomatis fallback jika tabel sumber_data kosong)
$daftar_sumber = [
    ['resep' => 'Bolu Tape Keju Lembut', 'judul' => 'Resep Bolu Tape Panggang Keju Lembut', 'situs' => 'Cookpad Indonesia', 'tanggal' => '2026-12-12'],
    ['resep' => 'Bolu Tape Keju Lembut', 'judul' => 'Tips Membuat Bolu Tape Anti Bantat', 'situs' => 'Sajian Sedap', 'tanggal' => '2026-12-12'],
    ['resep' => 'Nastar Wisman Lumer', 'judul' => 'Resep Nastar Klasik Lumer di Mulut', 'situs' => 'Orami', 'tanggal' => '2026-12-12'],
    ['resep' => 'Nastar Wisman Lumer', 'judul' => 'Takaran Selai Nanas & Kulit Nastar Lembut', 'situs' => 'Fimela', 'tanggal' => '2026-12-12'],
    ['resep' => 'Klepon Pandan Gula Merah', 'judul' => 'Resep Klepon Ketan Pandan Isi Gula Aren', 'situs' => 'Cookpad Indonesia', 'tanggal' => '2026-12-12'],
    ['resep' => 'Bolu Kukus Pandan Santan', 'judul' => 'Cara Membuat Bolu Kukus Pandan Mekar & Empuk', 'situs' => 'HaiBunda', 'tanggal' => '2026-12-12'],
    ['resep' => 'Kue Lumpur Kentang Kismis', 'judul' => 'Resep Kue Lumpur Kentang Lembut Khas Nusantara', 'situs' => 'Sajian Sedap', 'tanggal' => '2026-12-12'],
    ['resep' => 'Brownies Kukus Cokelat Lapis', 'judul' => 'Resep Brownies Kukus Cokelat Moist Tanpa Oven', 'situs' => 'Cookpad Indonesia', 'tanggal' => '2026-12-12'],
    ['resep' => 'Putri Salju Kacang Mede', 'judul' => 'Resep Kue Putri Salju Renyah & Lumer', 'situs' => 'Orami', 'tanggal' => '2026-12-12'],
    ['resep' => 'Serabi Kuah Kinca Pandan', 'judul' => 'Resep Serabi Bersarang Kuah Kinca Gula Merah', 'situs' => 'Fimela', 'tanggal' => '2026-12-12'],
];

$foto_aneka_kue = 'https://www.unileverfoodsolutions.co.id/id/inspirasi-chef/ragam-selera-di-restoran-indonesia/pilihan-jajanan-tradisional-yang-unik-dan-memikat-hati/jcr:content/parsys/content-aside-footer/textimage/image.transform/jpeg-optimized/image.1791971101784.jpg';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Resepin — Platform Resep Kue Indonesia</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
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
            --shadow-soft: 0 8px 24px rgba(59, 35, 20, 0.07);
            --shadow-card: 0 4px 14px rgba(59, 35, 20, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--bg-page);
            color: var(--text-main);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        h1, h2, h3 {
            font-family: var(--font-display);
            color: var(--primary-aren);
            letter-spacing: -0.01em;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            width: 100%;
        }

        /* ================= NAVBAR ================= */
        .navbar {
            background: var(--primary-aren);
            color: #FFFDF9;
            border-bottom: 1px solid #4F311E;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 78px;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 44px;
            height: 44px;
            background: #52321E;
            border: 1.5px solid #D9A76A;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #F6D8A8;
        }

        .brand-text h1 {
            font-size: 1.55rem;
            font-weight: 700;
            color: #FFFDF9;
            line-height: 1.1;
        }

        .brand-text span {
            font-size: 0.72rem;
            color: #E8D9C5;
            display: block;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #F3E8D8;
            transition: all 0.2s;
        }

        .nav-item:hover {
            background: rgba(255, 253, 249, 0.12);
            color: #FFFDF9;
        }

        .nav-item.active {
            background: var(--accent-pandan);
            color: #FFFDF9;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-login {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--accent-pandan);
            color: #FFFDF9;
            padding: 9px 20px;
            border-radius: 50px;
            font-size: 0.88rem;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-login:hover {
            background: var(--accent-pandan-dark);
        }

        /* ================= HERO TENTANG ================= */
        .about-hero-wrap {
            padding: 28px 0 36px;
        }

        .about-hero {
            background: linear-gradient(120deg, #F3E8D6 0%, #FAF6EE 58%, #E5F1E8 100%);
            border: 1px solid var(--border-warm);
            border-radius: 26px;
            padding: 38px 44px;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 36px;
            align-items: center;
            box-shadow: var(--shadow-soft);
        }

        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--bg-pandan-soft);
            border: 1px solid #C6DFCD;
            color: var(--accent-pandan-dark);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .about-hero h2 {
            font-size: 2.35rem;
            font-weight: 700;
            color: var(--primary-aren);
            line-height: 1.15;
            margin-bottom: 14px;
        }

        .about-hero p {
            font-size: 0.96rem;
            color: var(--text-muted);
            max-width: 600px;
            margin-bottom: 22px;
        }

        .hero-stats-row {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }

        .mini-stat {
            background: rgba(255, 253, 249, 0.9);
            border: 1px solid var(--border-warm);
            border-radius: 16px;
            padding: 12px 20px;
        }

        .mini-stat strong {
            display: block;
            font-family: var(--font-display);
            font-size: 1.35rem;
            color: var(--accent-caramel-dark);
            line-height: 1.1;
        }

        .mini-stat span {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 600;
        }

        .about-photo {
            border-radius: 22px;
            overflow: hidden;
            height: 240px;
            border: 3px solid rgba(255, 253, 249, 0.9);
            box-shadow: var(--shadow-card);
        }

        .about-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ================= 3 PILAR KEUNGGULAN ================= */
        .pillars-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-bottom: 44px;
        }

        .pillar-card {
            background: var(--bg-white);
            border: 1px solid var(--border-warm);
            border-radius: 22px;
            padding: 26px;
            box-shadow: var(--shadow-card);
            transition: transform 0.25s;
        }

        .pillar-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent-pandan);
        }

        .pillar-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            background: var(--bg-warm-soft);
            border: 1px solid var(--border-warm);
            color: var(--primary-aren);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .pillar-card h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--primary-aren);
        }

        .pillar-card p {
            font-size: 0.88rem;
            color: var(--text-muted);
        }

        /* ================= DATASET & SUMBER DATA ================= */
        .dataset-card {
            background: var(--bg-white);
            border: 1px solid var(--border-warm);
            border-radius: 24px;
            padding: 30px;
            box-shadow: var(--shadow-soft);
            margin-bottom: 60px;
        }

        .dataset-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }

        .dataset-header h3 {
            font-size: 1.55rem;
            font-weight: 700;
            color: var(--primary-aren);
            margin-bottom: 4px;
        }

        .dataset-header p {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .table-filter {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-page);
            border: 1px solid var(--border-warm);
            border-radius: 50px;
            padding: 8px 16px;
            width: 280px;
        }

        .table-filter input {
            border: none;
            background: transparent;
            outline: none;
            font-family: var(--font-body);
            font-size: 0.85rem;
            color: var(--text-main);
            width: 100%;
        }

        .table-wrap {
            border: 1px solid var(--border-warm);
            border-radius: 18px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.88rem;
            min-width: 680px;
        }

        thead {
            background: var(--bg-warm-soft);
        }

        th {
            padding: 14px 18px;
            text-align: left;
            font-weight: 700;
            color: var(--primary-aren);
            border-bottom: 1px solid var(--border-warm);
        }

        td {
            padding: 13px 18px;
            border-bottom: 1px solid var(--bg-warm-card);
            color: var(--text-main);
        }

        tbody tr:hover {
            background: var(--bg-page);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .site-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--bg-pandan-soft);
            color: var(--accent-pandan-dark);
            border: 1px solid #C6DFCD;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 700;
        }

        /* ================= FOOTER ================= */
        .footer {
            margin-top: auto;
            background: var(--primary-aren);
            color: #FAF6EE;
            padding: 22px 0;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-brand strong {
            font-family: var(--font-display);
            font-size: 1.32rem;
            display: block;
            line-height: 1.1;
        }

        .footer-brand small {
            font-size: 0.72rem;
            color: #E5D3BE;
        }

        .footer-right {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 0.82rem;
            color: #E8D9C5;
        }

        .scroll-top {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--accent-pandan);
            color: #FFFDF9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 960px) {
            .about-hero { grid-template-columns: 1fr; }
            .pillars-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .nav-menu { display: none; }
            .about-hero { padding: 26px; }
            .about-hero h2 { font-size: 1.85rem; }
            .table-filter { width: 100%; }
        }
    </style>
</head>
<body id="top">

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container nav-inner">
            <a href="index.php" class="brand">
                <div class="brand-logo">
                    <i data-lucide="cake-slice" size="24"></i>
                </div>
                <div class="brand-text">
                    <h1>Resepin</h1>
                    <span>Resep dan Panduan Membuat Kue Indonesia</span>
                </div>
            </a>

            <nav class="nav-menu">
                <a href="index.php" class="nav-item">
                    <i data-lucide="home" size="16"></i> Beranda
                </a>
                <a href="resep.php" class="nav-item">
                    <i data-lucide="book-open" size="16"></i> Resep
                </a>
                <a href="panduan.php" class="nav-item">
                    <i data-lucide="graduation-cap" size="16"></i> Panduan
                </a>
                <a href="favorit.php" class="nav-item">
                    <i data-lucide="heart" size="16"></i> Favorit
                </a>
                <a href="ai-agent.php" class="nav-item">
                    <i data-lucide="sparkles" size="16"></i> AI Agent
                </a>
                <a href="tentang.php" class="nav-item active">
                    <i data-lucide="info" size="16"></i> Tentang
                </a>
            </nav>

            <div class="nav-right">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn-login">
                        <i data-lucide="user" size="16"></i> Dashboard
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn-login">
                        <i data-lucide="user" size="16"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- HERO TENTANG -->
    <section class="about-hero-wrap">
        <div class="container">
            <div class="about-hero">
                <div>
                    <div class="badge-pill">
                        <i data-lucide="sparkles" size="15"></i>
                        Mengenal Platform Resepin
                    </div>
                    <h2>Tentang Resepin</h2>
                    <p>
                        <strong>Resepin</strong> adalah platform digital yang menghadirkan kurasi resep kue Indonesia—mulai dari bolu klasik, kue basah tradisional, kue kering, hingga jajanan pasar—yang dilengkapi panduan teknik dasar dan asisten AI untuk merekomendasikan resep secara presisi dari database.
                    </p>

                    <div class="hero-stats-row">
                        <div class="mini-stat">
                            <strong>Kue Nusantara</strong>
                            <span>Fokus Resep Indonesia</span>
                        </div>
                        <div class="mini-stat">
                            <strong>AI Konsultan</strong>
                            <span>Rekomendasi Otomatis</span>
                        </div>
                        <div class="mini-stat">
                            <strong>Terverifikasi</strong>
                            <span>Rujukan Sumber Jelas</span>
                        </div>
                    </div>
                </div>

                <div class="about-photo">
                    <img src="<?php echo htmlspecialchars($foto_aneka_kue); ?>" alt="Aneka Ragam Kue Tradisional Indonesia">
                </div>
            </div>
        </div>
    </section>

    <!-- 3 PILAR KEUNGGULAN -->
    <main class="container">
        <div class="pillars-grid">
            <div class="pillar-card">
                <div class="pillar-icon"><i data-lucide="book-open-check" size="22"></i></div>
                <h3>Takaran &amp; Langkah Terstruktur</h3>
                <p>Setiap resep disusun ulang dengan takaran gram yang jelas dan langkah bertahap agar mudah diikuti oleh pemula maupun penghobi baking.</p>
            </div>

            <div class="pillar-card">
                <div class="pillar-icon"><i data-lucide="bot" size="22"></i></div>
                <h3>Rekomendasi Berbasis Database</h3>
                <p>Fitur AI Agent mencocokkan pertanyaan dan bahan yang kamu miliki langsung dengan katalog resep teruji di dalam sistem Resepin.</p>
            </div>

            <div class="pillar-card">
                <div class="pillar-icon"><i data-lucide="shield-check" size="22"></i></div>
                <h3>Transparansi Sumber Referensi</h3>
                <p>Seluruh komposisi resep dan teknik pengolahan merujuk pada publikasi kuliner tepercaya yang tercatat rapi pada tabel sumber data.</p>
            </div>
        </div>

        <!-- TABEL DATASET & SUMBER DATA -->
        <section class="dataset-card">
            <div class="dataset-header">
                <div>
                    <h3>Dataset &amp; Sumber Data Resep</h3>
                    <p>Resep disusun ulang dari rujukan kuliner berikut agar takaran dan langkah pembuatan tetap akurat.</p>
                </div>

                <div class="table-filter">
                    <i data-lucide="search" size="16" color="#685242"></i>
                    <input type="text" id="filterSumber" onkeyup="saringTabel()" placeholder="Filter resep atau situs...">
                </div>
            </div>

            <div class="table-wrap">
                <table id="tabelSumber">
                    <thead>
                        <tr>
                            <th>Resep Kue</th>
                            <th>Judul Sumber Referensi</th>
                            <th>Situs Rujukan</th>
                            <th>Diakses</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($daftar_sumber as $s): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($s['resep']); ?></strong></td>
                                <td><?php echo htmlspecialchars($s['judul']); ?></td>
                                <td>
                                    <span class="site-badge">
                                        <i data-lucide="globe" size="13"></i>
                                        <?php echo htmlspecialchars($s['situs']); ?>
                                    </span>
                                </td>
                                <td style="color:var(--text-muted); font-weight:600;"><?php echo htmlspecialchars($s['tanggal']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <i data-lucide="cake-slice" size="28" color="#EED7BE"></i>
                <div>
                    <strong>Resepin</strong>
                    <small>Resep dan Panduan Membuat Kue Indonesia</small>
                </div>
            </div>

            <div class="footer-right">
                <span>&copy; <?php echo date('Y'); ?> Resepin. Semua hak cipta dilindungi.</span>
                <a href="#top" class="scroll-top" title="Kembali ke atas">
                    <i data-lucide="arrow-up" size="16"></i>
                </a>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();

        function saringTabel() {
            const input = document.getElementById('filterSumber').value.toLowerCase();
            const rows = document.querySelectorAll('#tabelSumber tbody tr');
            rows.forEach(row => {
                const teks = row.textContent.toLowerCase();
                row.style.display = teks.includes(input) ? '' : 'none';
            });
        }
    </script>
</body>
</html>