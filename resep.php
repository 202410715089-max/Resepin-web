<?php
require_once 'config.php';
require_once 'includes/data_resep.php';

// Filter pencarian & kategori dari parameter GET
$keyword = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$kategori_aktif = isset($_GET['kategori']) ? trim((string) $_GET['kategori']) : 'semua';

$normalisasi_teks = function ($teks) {
    $teks = strtolower((string) $teks);
    return preg_replace('/\s+/', ' ', str_replace('-', ' ', $teks));
};

$keyword_norm = $normalisasi_teks($keyword);

$hasil_resep = array_values(array_filter($resep_indonesia, function($item) use ($keyword_norm, $kategori_aktif, $normalisasi_teks) {
    $slug_kat = $item['slug_kat'] ?? '';
    $cocok_kat = ($kategori_aktif === 'semua' || $kategori_aktif === '') || ($slug_kat === $kategori_aktif);
    if (!$cocok_kat) {
        return false;
    }

    if ($keyword_norm === '') {
        return true;
    }

    $bahan_teks = is_array($item['bahan'] ?? null) ? implode(' ', $item['bahan']) : '';
    $gabungan = $normalisasi_teks(
        ($item['judul'] ?? '') . ' ' .
        ($item['deskripsi'] ?? '') . ' ' .
        ($item['kategori'] ?? '') . ' ' .
        $bahan_teks
    );

    return strpos($gabungan, $keyword_norm) !== false;
}));

// Jika di katalog tidak ketemu, coba cari dari Google (jika API Key & CX sudah diisi)
if ($keyword !== '' && empty($hasil_resep)) {
    $file_google = __DIR__ . '/includes/cari_google_resep.php';
    if (file_exists($file_google)) {
        require_once $file_google;
        if (function_exists('cariResepDariGoogle')) {
            $hasil_google = cariResepDariGoogle($keyword, 6);
            if (!empty($hasil_google) && is_array($hasil_google)) {
                $hasil_resep = array_map(function($g, $i) {
                    return [
                        'id'        => $g['id'] ?? (9000 + $i),
                        'judul'     => $g['judul'] ?? 'Resep dari Google',
                        'kategori'  => $g['kategori'] ?? 'Luar Katalog (Google)',
                        'slug_kat'  => $g['slug_kat'] ?? 'jajanan-pasar',
                        'rating'    => $g['rating'] ?? '4.8',
                        'waktu'     => $g['waktu'] ?? '30–45 menit',
                        'tingkat'   => $g['tingkat'] ?? 'Mudah',
                        'gambar'    => !empty($g['gambar']) ? $g['gambar'] : 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=640&q=80',
                        'deskripsi' => $g['ringkasan'] ?? 'Resep rujukan dari pencarian Google.',
                        'bahan'     => !empty($g['bahan']) ? $g['bahan'] : ['Lihat takaran pada sumber rujukan'],
                        'langkah'   => !empty($g['langkah']) ? $g['langkah'] : ['Buka tautan sumber rujukan untuk langkah lengkap']
                    ];
                }, $hasil_google, array_keys($hasil_google));
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Resep Kue Indonesia — Resepin</title>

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

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-body);
            background-color: var(--bg-page);
            color: var(--text-main);
            line-height: 1.55;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        h1, h2, h3 {
            font-family: var(--font-display);
            color: var(--primary-aren);
            letter-spacing: -0.01em;
        }

        a { text-decoration: none; color: inherit; }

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

        .brand { display: flex; align-items: center; gap: 12px; }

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

        .nav-menu { display: flex; align-items: center; gap: 8px; }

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

        .nav-item:hover { background: rgba(255, 253, 249, 0.12); color: #FFFDF9; }
        .nav-item.active { background: var(--accent-pandan); color: #FFFDF9; }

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

        .btn-login:hover { background: var(--accent-pandan-dark); }

        /* ================= PAGE HEADER & SEARCH ================= */
        .page-header {
            background: linear-gradient(120deg, #F3E8D6 0%, #FAF6EE 60%, #E5F1E8 100%);
            border-bottom: 1px solid var(--border-warm);
            padding: 36px 0 32px;
            margin-bottom: 32px;
        }

        .header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }

        .header-title h2 {
            font-size: 2.1rem;
            font-weight: 700;
            color: var(--primary-aren);
            margin-bottom: 4px;
        }

        .header-title p { color: var(--text-muted); font-size: 0.95rem; }

        .result-badge {
            background: var(--bg-white);
            border: 1px solid var(--border-warm);
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--primary-aren);
        }

        .big-search-form {
            display: flex;
            align-items: center;
            background: var(--bg-white);
            border: 1.5px solid var(--border-warm);
            border-radius: 50px;
            padding: 6px 6px 6px 22px;
            box-shadow: var(--shadow-soft);
            margin-bottom: 22px;
            transition: border-color 0.2s;
        }

        .big-search-form:focus-within { border-color: var(--accent-pandan); }

        .big-search-form input {
            flex: 1;
            border: none;
            outline: none;
            font-family: var(--font-body);
            font-size: 0.96rem;
            color: var(--text-main);
            background: transparent;
            padding: 8px 12px;
        }

        .big-search-form button {
            background: var(--accent-pandan);
            color: #FFFDF9;
            border: none;
            padding: 11px 26px;
            border-radius: 50px;
            font-family: var(--font-body);
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }

        .big-search-form button:hover { background: var(--accent-pandan-dark); }

        .filter-pills { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }

        .pill {
            padding: 8px 18px;
            border-radius: 50px;
            background: var(--bg-white);
            border: 1px solid var(--border-warm);
            font-size: 0.86rem;
            font-weight: 600;
            color: var(--text-main);
            transition: all 0.2s;
        }

        .pill:hover { background: var(--bg-warm-card); border-color: var(--accent-pandan); }
        .pill.active {
            background: var(--accent-pandan);
            color: #FFFDF9;
            border-color: var(--accent-pandan);
            box-shadow: 0 4px 12px rgba(46, 111, 64, 0.18);
        }

        /* ================= RECIPES GRID ================= */
        .recipes-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
            margin-bottom: 64px;
        }

        .recipe-card {
            background: var(--bg-white);
            border: 1px solid var(--border-warm);
            border-radius: 22px;
            padding: 14px;
            box-shadow: var(--shadow-card);
            transition: all 0.25s;
            display: flex;
            flex-direction: column;
        }

        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-soft);
            border-color: var(--accent-pandan);
        }

        .recipe-thumb {
            position: relative;
            height: 185px;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 14px;
            background: var(--bg-warm-card);
        }

        .recipe-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .recipe-card:hover .recipe-thumb img { transform: scale(1.05); }

        .cat-tag {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255, 253, 249, 0.95);
            backdrop-filter: blur(4px);
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--accent-pandan-dark);
        }

        .fav-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(59, 35, 20, 0.58);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 253, 249, 0.65);
            color: #FFFDF9;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
        }

        .fav-btn:hover { background: var(--accent-caramel-dark); }

        .recipe-title {
            font-size: 1.06rem;
            font-weight: 700;
            color: var(--primary-aren);
            margin-bottom: 6px;
            line-height: 1.3;
        }

        .recipe-desc {
            font-size: 0.83rem;
            color: var(--text-muted);
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .recipe-meta {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 0.82rem;
            color: var(--text-muted);
            font-weight: 600;
            margin-bottom: 14px;
            padding-top: 10px;
            border-top: 1px dashed var(--border-warm);
        }

        .recipe-meta span { display: inline-flex; align-items: center; gap: 4px; }

        .btn-recipe {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: var(--bg-warm-soft);
            color: var(--primary-aren);
            padding: 10px 14px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            border: 1px solid var(--border-warm);
            cursor: pointer;
            width: 100%;
            font-family: var(--font-body);
            transition: all 0.2s;
        }

        .btn-recipe:hover { background: var(--accent-pandan); color: #FFFDF9; border-color: var(--accent-pandan); }

        .empty-state {
            text-align: center;
            background: var(--bg-white);
            border: 1px solid var(--border-warm);
            border-radius: 24px;
            padding: 56px 24px;
            margin-bottom: 64px;
        }

        /* ================= MODAL DETAIL RESEP ================= */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(42, 25, 14, 0.55);
            backdrop-filter: blur(4px);
            z-index: 999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.open { display: flex; }

        .modal-box {
            background: var(--bg-white);
            border-radius: 24px;
            max-width: 680px;
            width: 100%;
            max-height: 88vh;
            overflow-y: auto;
            box-shadow: 0 20px 50px rgba(42, 25, 14, 0.22);
            position: relative;
        }

        .modal-close {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--bg-white);
            border: 1px solid var(--border-warm);
            color: var(--primary-aren);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
        }

        .modal-hero { height: 240px; width: 100%; object-fit: cover; }
        .modal-content { padding: 26px 30px 32px; }
        .modal-content h2 { font-size: 1.72rem; font-weight: 700; margin: 8px 0; }

        .modal-section-title {
            font-family: var(--font-display);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--primary-aren);
            margin: 20px 0 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-list { padding-left: 20px; color: var(--text-main); font-size: 0.92rem; }
        .modal-list li { margin-bottom: 6px; }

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

        .footer-brand { display: flex; align-items: center; gap: 10px; }
        .footer-brand strong { font-family: var(--font-display); font-size: 1.32rem; display: block; line-height: 1.1; }
        .footer-brand small { font-size: 0.72rem; color: #E5D3BE; }
        .footer-right { display: flex; align-items: center; gap: 16px; font-size: 0.82rem; color: #EED7BE; }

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

        @media (max-width: 1024px) { .recipes-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) { .nav-menu { display: none; } .recipes-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 500px) { .recipes-grid { grid-template-columns: 1fr; } }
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
                <a href="index.php" class="nav-item"><i data-lucide="home" size="16"></i> Beranda</a>
                <a href="resep.php" class="nav-item active"><i data-lucide="book-open" size="16"></i> Resep</a>
                <a href="panduan.php" class="nav-item"><i data-lucide="graduation-cap" size="16"></i> Panduan</a>
                <a href="favorit.php" class="nav-item"><i data-lucide="heart" size="16"></i> Favorit</a>
                <a href="ai-agent.php" class="nav-item"><i data-lucide="sparkles" size="16"></i> AI Agent</a>
                <a href="tentang.php" class="nav-item"><i data-lucide="info" size="16"></i> Tentang</a>
            </nav>

            <div class="nav-right">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn-login"><i data-lucide="user" size="16"></i> Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login"><i data-lucide="user" size="16"></i> Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- HEADER & PENCARIAN -->
    <section class="page-header">
        <div class="container">
            <div class="header-top">
                <div class="header-title">
                    <h2>Koleksi Resep Kue Indonesia</h2>
                    <p>Pilih kategori atau cari resep kue nusantara favoritmu dari bolu, kue basah, hingga jajanan pasar.</p>
                </div>
                <div class="result-badge">
                    Menampilkan <?php echo count($hasil_resep); ?> Resep
                </div>
            </div>

            <form action="resep.php" method="GET" class="big-search-form">
                <i data-lucide="search" size="20" color="#685242"></i>
                <?php if($kategori_aktif !== 'semua'): ?>
                    <input type="hidden" name="kategori" value="<?php echo htmlspecialchars($kategori_aktif); ?>">
                <?php endif; ?>
                <input type="text" name="q" value="<?php echo htmlspecialchars($keyword); ?>" placeholder="Cari resep klepon, bolu tape, nastar, serabi, brownies kukus...">
                <button type="submit">Cari Resep <i data-lucide="arrow-right" size="16"></i></button>
            </form>

            <div class="filter-pills">
                <a href="resep.php" class="pill <?php echo ($kategori_aktif === 'semua' || $kategori_aktif === '') ? 'active' : ''; ?>">Semua (200)</a>
                <a href="resep.php?kategori=bolu" class="pill <?php echo $kategori_aktif === 'bolu' ? 'active' : ''; ?>">Bolu Nusantara</a>
                <a href="resep.php?kategori=kue-basah" class="pill <?php echo $kategori_aktif === 'kue-basah' ? 'active' : ''; ?>">Kue Basah</a>
                <a href="resep.php?kategori=kue-kering" class="pill <?php echo $kategori_aktif === 'kue-kering' ? 'active' : ''; ?>">Kue Kering</a>
                <a href="resep.php?kategori=jajanan-pasar" class="pill <?php echo $kategori_aktif === 'jajanan-pasar' ? 'active' : ''; ?>">Jajanan Pasar</a>
                <a href="resep.php?kategori=kue-kukus" class="pill <?php echo $kategori_aktif === 'kue-kukus' ? 'active' : ''; ?>">Kue Kukus</a>
            </div>
        </div>
    </section>

    <!-- DAFTAR KARTU RESEP -->
    <main class="container">
        <?php if(count($hasil_resep) > 0): ?>
            <div class="recipes-grid">
                <?php foreach($hasil_resep as $r): ?>
                    <article class="recipe-card">
                        <div class="recipe-thumb">
                            <span class="cat-tag"><?php echo htmlspecialchars($r['kategori']); ?></span>
                            <img src="<?php echo htmlspecialchars($r['gambar']); ?>" alt="<?php echo htmlspecialchars($r['judul']); ?>" loading="lazy">
                            <a href="toggle_favorit.php?id=<?php echo $r['id']; ?>" class="fav-btn" title="Simpan ke Favorit">
                                <i data-lucide="heart" size="15"></i>
                            </a>
                        </div>

                        <h3 class="recipe-title"><?php echo htmlspecialchars($r['judul']); ?></h3>
                        <p class="recipe-desc"><?php echo htmlspecialchars($r['deskripsi']); ?></p>

                        <div class="recipe-meta">
                            <span><i data-lucide="star" size="14" fill="#F5B82E" color="#F5B82E"></i> <?php echo $r['rating']; ?></span>
                            <span><i data-lucide="clock" size="14"></i> <?php echo $r['waktu']; ?></span>
                            <span><i data-lucide="chef-hat" size="14"></i> <?php echo $r['tingkat']; ?></span>
                        </div>

                        <button type="button" class="btn-recipe" onclick='bukaModalResep(<?php echo json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
                            Lihat Resep <i data-lucide="arrow-right" size="15"></i>
                        </button>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i data-lucide="search-x" size="48" color="#C47A36"></i>
                <h3>Resep tidak ditemukan</h3>
                <p>Maaf, resep dengan kata kunci "<strong><?php echo htmlspecialchars($keyword); ?></strong>" belum tersedia.</p>
                <a href="resep.php" class="btn-login" style="margin-top:14px;">Tampilkan Semua 200 Resep</a>
            </div>
        <?php endif; ?>
    </main>

    <!-- MODAL POPUP DETAIL RESEP -->
    <div class="modal-overlay" id="modalResep" onclick="tutupModalLuar(event)">
        <div class="modal-box">
            <button type="button" class="modal-close" onclick="tutupModal()">
                <i data-lucide="x" size="20"></i>
            </button>
            <img id="mGambar" src="" alt="" class="modal-hero">
            <div class="modal-content">
                <span id="mKategori" class="result-badge" style="font-size:0.78rem; padding:4px 12px;"></span>
                <h2 id="mJudul"></h2>
                <p id="mDeskripsi" style="color:var(--text-muted); font-size:0.92rem; margin-bottom:12px;"></p>
                <div class="recipe-meta" style="margin-bottom:0;">
                    <span><i data-lucide="star" size="15" fill="#F5B82E" color="#F5B82E"></i> <strong id="mRating"></strong></span>
                    <span><i data-lucide="clock" size="15"></i> <span id="mWaktu"></span></span>
                    <span><i data-lucide="chef-hat" size="15"></i> <span id="mTingkat"></span></span>
                </div>

                <div class="modal-section-title">
                    <i data-lucide="shopping-basket" size="18"></i> Bahan-Bahan
                </div>
                <ul id="mBahan" class="modal-list"></ul>

                <div class="modal-section-title">
                    <i data-lucide="list-ordered" size="18"></i> Langkah Pembuatan
                </div>
                <ol id="mLangkah" class="modal-list"></ol>
            </div>
        </div>
    </div>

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

        function bukaModalResep(data) {
            document.getElementById('mGambar').src = data.gambar;
            document.getElementById('mKategori').textContent = data.kategori;
            document.getElementById('mJudul').textContent = data.judul;
            document.getElementById('mDeskripsi').textContent = data.deskripsi;
            document.getElementById('mRating').textContent = data.rating;
            document.getElementById('mWaktu').textContent = data.waktu;
            document.getElementById('mTingkat').textContent = data.tingkat;

            const listBahan = document.getElementById('mBahan');
            listBahan.innerHTML = '';
            data.bahan.forEach(b => {
                const li = document.createElement('li');
                li.textContent = b;
                listBahan.appendChild(li);
            });

            const listLangkah = document.getElementById('mLangkah');
            listLangkah.innerHTML = '';
            data.langkah.forEach(l => {
                const li = document.createElement('li');
                li.textContent = l;
                listLangkah.appendChild(li);
            });

            document.getElementById('modalResep').classList.add('open');
        }

        function tutupModal() {
            document.getElementById('modalResep').classList.remove('open');
        }

        function tutupModalLuar(e) {
            if (e.target.id === 'modalResep') {
                tutupModal();
            }
        }
    </script>
</body>
</html>