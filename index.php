<?php
require_once 'config.php';
require_once 'includes/data_resep.php';

$total_resep = isset($resep_indonesia) && is_array($resep_indonesia) ? count($resep_indonesia) : 0;
$resep_unggulan = $total_resep > 0 ? array_slice($resep_indonesia, 0, 6) : [];

$logo_brand = '';
foreach (['assets/img/logo.png', 'assets/img/logo.webp', 'assets/img/logo.jpg'] as $kandidat) {
    if (file_exists(__DIR__ . '/' . $kandidat)) {
        $logo_brand = $kandidat;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resepin — Resep, AI Agent &amp; Panduan Kue Indonesia</title>
    <?php if ($logo_brand !== ''): ?>
        <link rel="icon" href="<?php echo htmlspecialchars($logo_brand); ?>">
    <?php endif; ?>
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
            --text-main: #2A190E;
            --text-muted: #685242;
            --border-warm: #E3D5C1;
            --font-display: 'Playfair Display', Georgia, serif;
            --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --shadow-soft: 0 10px 28px rgba(59, 35, 20, 0.07);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: var(--font-body);
            background-color: var(--bg-page);
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        h1, h2, h3 {
            font-family: var(--font-display);
            color: var(--primary-aren);
            letter-spacing: -0.01em;
        }
        a { text-decoration: none; color: inherit; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; width: 100%; }

        /* Topbar gula aren & krem */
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
            height: 70px;
            gap: 16px;
        }
        .brand-mini {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-display);
            font-size: 1.35rem;
            font-weight: 700;
            color: #FFFDF9;
        }
        .brand-mini-box {
            width: 38px; height: 38px; border-radius: 11px;
            background: #52321E; border: 1.5px solid #D9A76A;
            color: #F6D8A8; display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .brand-mini-box img { width: 100%; height: 100%; object-fit: contain; }
        .nav-tools { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .nav-link {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 13px; border-radius: 50px;
            font-size: 0.84rem; font-weight: 600; color: #F3E8D8;
            transition: 0.2s;
        }
        .nav-link:hover { background: rgba(255, 253, 249, 0.12); color: #FFFDF9; }
        .nav-login {
            background: var(--accent-pandan); color: #FFFDF9;
            padding: 7px 16px; border-radius: 50px;
            font-size: 0.84rem; font-weight: 700;
            transition: 0.2s;
        }
        .nav-login:hover { background: var(--accent-pandan-dark); }

        /* Hero tengah */
        .hero-center {
            text-align: center;
            padding: 44px 16px 26px;
            max-width: 780px;
            margin: 0 auto;
        }
        .hero-center h1 {
            font-size: 2.75rem;
            font-weight: 700;
            color: var(--primary-aren);
            margin-bottom: 10px;
            line-height: 1.15;
        }
        .hero-center p {
            color: var(--text-muted);
            font-size: 1rem;
            margin-bottom: 22px;
        }
        .search-pill-box {
            display: flex;
            align-items: center;
            background: var(--bg-white);
            border: 1.5px solid var(--border-warm);
            border-radius: 50px;
            padding: 6px 8px 6px 18px;
            box-shadow: var(--shadow-soft);
            max-width: 560px;
            margin: 0 auto;
        }
        .search-pill-box:focus-within { border-color: var(--accent-pandan); }
        .search-pill-box input {
            flex: 1; border: none; outline: none; background: transparent;
            font-family: var(--font-body); font-size: 0.92rem; color: var(--text-main);
        }
        .search-pill-btn {
            width: 38px; height: 38px; border-radius: 50%; border: none;
            background: var(--accent-pandan); color: #FFFDF9;
            display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; transition: 0.2s;
        }
        .search-pill-btn:hover { background: var(--accent-pandan-dark); }

        /* 3 Kotak Utama */
        .three-grid-title {
            text-align: center;
            font-size: 1.48rem;
            font-weight: 700;
            margin: 14px 0 18px;
            color: var(--primary-aren);
        }
        .three-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }
        .hub-card {
            text-align: left;
            border: 1.5px solid var(--border-warm);
            border-radius: 20px;
            padding: 22px;
            cursor: pointer;
            transition: all 0.22s ease;
            display: flex;
            flex-direction: column;
            gap: 10px;
            position: relative;
        }
        .hub-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-soft); }
        .hub-card.card-resep { background: var(--bg-white); }
        .hub-card.card-ai {
            background: linear-gradient(155deg, #F3E8D6 0%, #FFFDF9 100%);
            border-color: var(--accent-caramel);
            box-shadow: 0 10px 24px rgba(196, 122, 54, 0.14);
        }
        .hub-card.card-panduan { background: var(--bg-warm-card); }
        .hub-card.active-card {
            outline: 2.5px solid var(--accent-pandan);
            transform: translateY(-3px);
        }
        .hub-icon {
            width: 42px; height: 42px; border-radius: 12px;
            background: var(--bg-pandan-soft); color: var(--accent-pandan-dark);
            border: 1px solid #C6DEC9;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .hub-card.card-ai .hub-icon {
            background: #F9E9D8; color: #9C571B; border-color: #E8C8A5;
        }
        .hub-tag {
            font-size: 0.72rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.05em; color: var(--accent-pandan-dark);
        }
        .hub-card.card-ai .hub-tag { color: #9C571B; }
        .hub-card h2 { font-size: 1.32rem; font-weight: 700; }
        .hub-card p { font-size: 0.88rem; color: var(--text-muted); flex: 1; }
        .hub-cta {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 0.84rem; font-weight: 700; color: var(--primary-aren);
            margin-top: 4px;
        }

        /* Workspace Dinamis */
        .workspace-box {
            background: var(--bg-white);
            border: 1.5px solid var(--border-warm);
            border-radius: 22px;
            padding: 26px;
            box-shadow: var(--shadow-soft);
            margin-bottom: 44px;
        }
        .ws-header {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px; padding-bottom: 14px;
            border-bottom: 1px solid var(--border-warm); margin-bottom: 20px;
        }
        .ws-header h3 { font-size: 1.4rem; font-weight: 700; color: var(--primary-aren); }
        .btn-primary {
            display: inline-flex; align-items: center; gap: 7px;
            background: var(--accent-pandan); color: #FFFDF9; border: none;
            padding: 10px 18px; border-radius: 50px; font-weight: 700;
            font-family: var(--font-body); font-size: 0.85rem; cursor: pointer;
            transition: 0.2s;
        }
        .btn-primary:hover { background: var(--accent-pandan-dark); }
        .btn-soft {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--bg-warm-soft); color: var(--primary-aren);
            border: 1px solid var(--border-warm); padding: 9px 16px;
            border-radius: 50px; font-weight: 700; font-family: var(--font-body);
            font-size: 0.84rem; cursor: pointer; transition: 0.2s;
        }
        .btn-soft:hover { background: var(--bg-pandan-soft); border-color: #B9D6BE; }

        .resep-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .resep-item {
            border: 1px solid var(--border-warm); border-radius: 16px;
            overflow: hidden; background: var(--bg-white); display: flex; flex-direction: column;
        }
        .resep-item img { width: 100%; height: 155px; object-fit: cover; }
        .resep-item-body { padding: 15px; flex: 1; display: flex; flex-direction: column; }
        .badge-cat {
            background: var(--bg-pandan-soft); color: var(--accent-pandan-dark);
            font-size: 0.72rem; font-weight: 700; padding: 3px 10px;
            border-radius: 50px; width: fit-content; margin-bottom: 6px;
        }
        .resep-item h4 { font-family: var(--font-display); color: var(--primary-aren); font-size: 1.05rem; margin-bottom: 6px; }
        .resep-meta { font-size: 0.78rem; color: var(--text-muted); margin-bottom: 10px; }
        .detail-drawer {
            margin-top: 20px; background: var(--bg-warm-card);
            border: 1.5px solid var(--accent-pandan); border-radius: 18px; padding: 20px;
        }
        .detail-drawer ul, .detail-drawer ol { margin: 8px 0 12px 20px; font-size: 0.9rem; }
        .detail-drawer li { margin-bottom: 5px; }

        .ai-feature-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 18px; }
        .ai-mini-card {
            border: 1px solid var(--border-warm); background: var(--bg-page);
            border-radius: 16px; padding: 16px;
        }
        .ai-mini-card h4 { font-family: var(--font-display); font-size: 1.02rem; margin-bottom: 6px; color: var(--primary-aren); }
        .ai-mini-card p { font-size: 0.84rem; color: var(--text-muted); }

        .guide-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .guide-card {
            border: 1px solid var(--border-warm); background: var(--bg-page);
            border-radius: 16px; padding: 18px;
        }
        .guide-card h4 { font-family: var(--font-display); font-size: 1.04rem; color: var(--primary-aren); margin-bottom: 8px; }
        .guide-card ul { margin-left: 18px; font-size: 0.88rem; }
        .guide-card li { margin-bottom: 6px; }

        @media (max-width: 900px) {
            .three-cards, .resep-grid, .ai-feature-grid, .guide-grid { grid-template-columns: 1fr; }
            .hero-center h1 { font-size: 2.15rem; }
        }
    </style>
</head>
<body>

    <!-- Bar utilitas / tools di atas -->
    <header class="navbar">
        <div class="container nav-inner">
            <a href="index.php" class="brand-mini">
                <div class="brand-mini-box">
                    <?php if ($logo_brand !== ''): ?>
                        <img src="<?php echo htmlspecialchars($logo_brand); ?>" alt="Resepin">
                    <?php else: ?>
                        <i data-lucide="cake-slice" size="20"></i>
                    <?php endif; ?>
                </div>
                <span>Resepin</span>
            </a>

            <div class="nav-tools">
                <a href="resep.php" class="nav-link"><i data-lucide="book-open" size="15"></i> Katalog (<?php echo $total_resep; ?>)</a>
                <a href="panduan.php" class="nav-link"><i data-lucide="graduation-cap" size="15"></i> Panduan</a>
                <a href="favorit.php" class="nav-link"><i data-lucide="heart" size="15"></i> Favorit</a>
                <a href="tentang.php" class="nav-link"><i data-lucide="info" size="15"></i> Tentang</a>
                <a href="login.php" class="nav-login">Login</a>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- Judul web & deskripsi singkat di tengah -->
        <section class="hero-center">
            <h1>Resepin</h1>
            <p>Ruang eksplorasi kue Indonesia, panduan baking anti gagal, dan <strong>AI Agent</strong> pintar yang membantu mencari resep dari katalog maupun luaran web.</p>

            <form action="resep.php" method="GET" class="search-pill-box">
                <input type="text" name="q" placeholder="Cari resep kue, bahan, atau inspirasi camilan...">
                <button type="submit" class="search-pill-btn" aria-label="Cari">
                    <i data-lucide="search" size="17"></i>
                </button>
            </form>
        </section>

        <h2 class="three-grid-title">Pilih Pusat Aktivitas Utama Resepin</h2>

        <!-- 3 Kotak Utama: Kiri = Resep, Tengah = AI Agent (Utama), Kanan = Panduan -->
        <section class="three-cards">
            <button type="button" id="card-resep" class="hub-card card-resep" onclick="bukaWorkspace('resep')">
                <div class="hub-icon"><i data-lucide="utensils-crossed" size="21"></i></div>
                <span class="hub-tag">Kolom Kiri • Koleksi Kue</span>
                <h2>Resep Kue</h2>
                <p>Lihat resep pilihan lengkap dengan gambar, daftar bahan, panduan, dan cara membuat langkah demi langkah.</p>
                <span class="hub-cta">Buka Daftar Resep <i data-lucide="arrow-down-right" size="16"></i></span>
            </button>

            <button type="button" id="card-ai" class="hub-card card-ai active-card" onclick="bukaWorkspace('ai')">
                <div class="hub-icon"><i data-lucide="sparkles" size="21"></i></div>
                <span class="hub-tag">Kolom Tengah • Fitur Utama</span>
                <h2>AI Agent Resepin</h2>
                <p>Pusat fitur AI: tanya jawab + analisis foto, pencocok bahan &amp; resep luar katalog, serta diagnosa kue Forward Chaining.</p>
                <span class="hub-cta">Buka Semua Fitur AI <i data-lucide="arrow-down-right" size="16"></i></span>
            </button>

            <button type="button" id="card-panduan" class="hub-card card-panduan" onclick="bukaWorkspace('panduan')">
                <div class="hub-icon"><i data-lucide="book-check" size="21"></i></div>
                <span class="hub-tag">Kolom Kanan • Tips &amp; Teknik</span>
                <h2>Panduan Resep &amp; Baking</h2>
                <p>Panduan praktis takaran, suhu oven, kukusan, dan cara memakai fitur Resepin agar hasil kue lebih konsisten.</p>
                <span class="hub-cta">Buka Panduan <i data-lucide="arrow-down-right" size="16"></i></span>
            </button>
        </section>

        <!-- Workspace Dinamis sesuai kotak yang diklik -->
        <section class="workspace-box" id="workspaceArea">
            <!-- 1. WORKSPACE AI AGENT (AKTIF DEFAULT DI TENGAH) -->
            <div id="ws-ai">
                <div class="ws-header">
                    <div>
                        <h3>AI Agent Resepin — Semua Fitur Kecerdasan Buatan</h3>
                        <small style="color:var(--text-muted);">Terhubung langsung ke <code>ai-agent.php</code> dan <?php echo $total_resep; ?> resep Resepin.</small>
                    </div>
                    <a href="ai-agent.php" class="btn-primary"><i data-lucide="maximize-2" size="15"></i> Buka Mode Layar Penuh</a>
                </div>

                <div class="ai-feature-grid">
                    <div class="ai-mini-card">
                        <h4>1. Chat Agent + Vision + RAG</h4>
                        <p>Tanya resep, takaran loyang, atau unggah foto adonan/kue untuk dicek kondisinya dengan konteks database Resepin.</p>
                    </div>
                    <div class="ai-mini-card">
                        <h4>2. Pencocok Bahan &amp; Luar Web</h4>
                        <p>Cocokkan bahan ke katalog web (TF-IDF Cosine Similarity) dan cari ide resep kue dari luar katalog web.</p>
                    </div>
                    <div class="ai-mini-card">
                        <h4>3. Sistem Pakar Forward Chaining</h4>
                        <p>Diagnosa penyebab kue bantat, ambles, meleber, atau retak lengkap dengan solusi dan Certainty Factor.</p>
                    </div>
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <a href="ai-agent.php" class="btn-primary"><i data-lucide="message-square-sparkles" size="16"></i> Mulai Chat &amp; Kirim Foto</a>
                    <button type="button" class="btn-soft" onclick="bukaWorkspace('resep')"><i data-lucide="utensils-crossed" size="15"></i> Lihat Resep Bergambar</button>
                </div>
            </div>

            <!-- 2. WORKSPACE RESEP (KOLOM KIRI) -->
            <div id="ws-resep" style="display:none;">
                <div class="ws-header">
                    <div>
                        <h3>Koleksi Resep Kue (Gambar, Panduan &amp; Cara Membuat)</h3>
                        <small style="color:var(--text-muted);">Klik salah satu resep untuk melihat bahan, panduan, dan langkah cara membuatnya.</small>
                    </div>
                    <a href="resep.php" class="btn-primary"><i data-lucide="grid" size="15"></i> Lihat Semua <?php echo $total_resep; ?> Resep</a>
                </div>

                <?php if (!empty($resep_unggulan)): ?>
                    <div class="resep-grid">
                        <?php foreach ($resep_unggulan as $idx => $r): ?>
                            <div class="resep-item">
                                <img src="<?php echo htmlspecialchars($r['gambar'] ?? 'assets/img/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($r['judul'] ?? 'Resep'); ?>">
                                <div class="resep-item-body">
                                    <span class="badge-cat"><?php echo htmlspecialchars($r['kategori'] ?? 'Kue Indonesia'); ?></span>
                                    <h4><?php echo htmlspecialchars($r['judul'] ?? 'Judul Resep'); ?></h4>
                                    <div class="resep-meta">
                                        Waktu: <?php echo htmlspecialchars($r['waktu'] ?? '-'); ?>
                                        <?php if (!empty($r['tingkat'])): ?> • <?php echo htmlspecialchars($r['tingkat']); ?><?php endif; ?>
                                    </div>
                                    <button type="button" class="btn-soft" style="margin-top:auto; justify-content:center;" onclick="tampilkanDetailResep(<?php echo $idx; ?>)">
                                        <i data-lucide="chef-hat" size="15"></i> Lihat Bahan &amp; Cara Buat
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div id="detailResepBox" class="detail-drawer" style="display:none;"></div>
                <?php else: ?>
                    <p style="color:var(--text-muted);">Data resep belum termuat. Pastikan <code>includes/data_resep.php</code> tersedia.</p>
                <?php endif; ?>
            </div>

            <!-- 3. WORKSPACE PANDUAN (KOLOM KANAN) -->
            <div id="ws-panduan" style="display:none;">
                <div class="ws-header">
                    <div>
                        <h3>Panduan Resep, Teknik Baking &amp; Penggunaan Resepin</h3>
                        <small style="color:var(--text-muted);">Panduan praktis memasak kue sekaligus cara memanfaatkan fitur web Resepin.</small>
                    </div>
                    <a href="panduan.php" class="btn-primary"><i data-lucide="graduation-cap" size="15"></i> Panduan Lengkap</a>
                </div>

                <div class="guide-grid">
                    <div class="guide-card">
                        <h4>Panduan Resep &amp; Teknik Dasar Kue</h4>
                        <ul>
                            <li><strong>Oven &amp; Bolu:</strong> Panaskan oven 10–15 menit sebelum adonan masuk; hindari membuka pintu oven terlalu cepat.</li>
                            <li><strong>Kukusan:</strong> Pastikan air sudah mendidih bergejolak dan lapisi tutup kukusan dengan kain bersih agar uap tidak menetes.</li>
                            <li><strong>Kue Kering:</strong> Gunakan mentega bersuhu ruang yang masih kokoh agar adonan tidak meleber saat dipanggang.</li>
                            <li><strong>Takaran:</strong> Timbang bahan kering dan cair bila memungkinkan agar tekstur konsisten.</li>
                        </ul>
                    </div>
                    <div class="guide-card">
                        <h4>Panduan Menggunakan Web Resepin</h4>
                        <ul>
                            <li><strong>Kolom Resep:</strong> Jelajahi resep kue pilihan lengkap dengan bahan dan langkah cara membuat.</li>
                            <li><strong>Kolom AI Agent:</strong> Gunakan untuk tanya jawab, cek foto kue/adonan, cari resep di luar katalog, atau diagnosa kegagalan kue.</li>
                            <li><strong>Pencarian &amp; Favorit:</strong> Gunakan kolom cari di atas untuk mencari judul atau bahan tertentu dengan cepat.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php if (file_exists('includes/footer.php')) include 'includes/footer.php'; ?>

    <script>
        lucide.createIcons();
        const dataResepUnggulan = <?php echo json_encode($resep_unggulan, JSON_UNESCAPED_UNICODE); ?>;

        function bukaWorkspace(tipe) {
            document.getElementById('ws-resep').style.display = (tipe === 'resep') ? 'block' : 'none';
            document.getElementById('ws-ai').style.display = (tipe === 'ai') ? 'block' : 'none';
            document.getElementById('ws-panduan').style.display = (tipe === 'panduan') ? 'block' : 'none';

            document.getElementById('card-resep').classList.toggle('active-card', tipe === 'resep');
            document.getElementById('card-ai').classList.toggle('active-card', tipe === 'ai');
            document.getElementById('card-panduan').classList.toggle('active-card', tipe === 'panduan');

            document.getElementById('workspaceArea').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function tampilkanDetailResep(idx) {
            const item = dataResepUnggulan[idx];
            const box = document.getElementById('detailResepBox');
            if (!item || !box) return;

            const bahanHtml = Array.isArray(item.bahan)
                ? '<ul>' + item.bahan.map(b => '<li>' + escapeHtml(String(b)) + '</li>').join('') + '</ul>'
                : '<p>Detail bahan tersedia di halaman resep.</p>';

            const langkahHtml = Array.isArray(item.langkah)
                ? '<ol>' + item.langkah.map(l => '<li>' + escapeHtml(String(l)) + '</li>').join('') + '</ol>'
                : '<p>Langkah pembuatan tersedia di halaman resep.</p>';

            box.innerHTML =
                '<div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap;">' +
                    '<h4 style="font-family:\'Playfair Display\',Georgia,serif; font-size:1.18rem; color:#3B2314;">' + escapeHtml(item.judul || '') + '</h4>' +
                    '<button type="button" class="btn-soft" onclick="document.getElementById(\'detailResepBox\').style.display=\'none\'">Tutup</button>' +
                '</div>' +
                '<p style="font-size:0.84rem; color:#685242; margin:4px 0 12px;">Kategori: ' + escapeHtml(item.kategori || '-') + ' • Waktu: ' + escapeHtml(item.waktu || '-') + '</p>' +
                '<strong>Bahan-bahan:</strong>' + bahanHtml +
                '<strong>Panduan &amp; Cara Membuat:</strong>' + langkahHtml;

            box.style.display = 'block';
            box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function escapeHtml(str) {
            return str
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }
    </script>
</body>
</html>