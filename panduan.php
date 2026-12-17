<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Membuat Kue Indonesia — Resepin</title>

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

        h1, h2, h3, h4 {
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

        /* ================= HERO BANNER PANDUAN ================= */
        .guide-hero-wrap {
            padding: 28px 0 36px;
        }

        .guide-hero {
            background: linear-gradient(120deg, #F3E8D6 0%, #FAF6EE 58%, #E5F1E8 100%);
            border: 1px solid var(--border-warm);
            border-radius: 26px;
            padding: 36px 44px;
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 32px;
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

        .guide-hero h2 {
            font-size: 2.35rem;
            font-weight: 700;
            color: var(--primary-aren);
            line-height: 1.15;
            margin-bottom: 12px;
        }

        .guide-hero p {
            font-size: 0.98rem;
            color: var(--text-muted);
            max-width: 580px;
        }

        .hero-photo {
            border-radius: 20px;
            overflow: hidden;
            height: 210px;
            border: 3px solid rgba(255, 253, 249, 0.9);
            box-shadow: var(--shadow-card);
        }

        .hero-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ================= GRID 6 KARTU PANDUAN ================= */
        .section-heading {
            margin-bottom: 22px;
        }

        .section-heading h3 {
            font-size: 1.55rem;
            font-weight: 700;
            color: var(--primary-aren);
        }

        .section-heading p {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .tips-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-bottom: 48px;
        }

        .tip-card {
            background: var(--bg-white);
            border: 1px solid var(--border-warm);
            border-radius: 22px;
            padding: 26px;
            box-shadow: var(--shadow-card);
            transition: all 0.25s;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .tip-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-soft);
            border-color: var(--accent-pandan);
        }

        .tip-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .tip-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            background: var(--bg-warm-soft);
            border: 1px solid var(--border-warm);
            color: var(--primary-aren);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tip-number {
            font-family: var(--font-display);
            font-size: 1.4rem;
            color: var(--accent-caramel);
            font-weight: 700;
        }

        .tip-card h4 {
            font-size: 1.12rem;
            font-weight: 700;
            color: var(--primary-aren);
            margin-bottom: 10px;
            line-height: 1.35;
        }

        .tip-card p {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-bottom: 18px;
            flex: 1;
        }

        .tip-note {
            background: var(--bg-warm-card);
            border-left: 3px solid var(--accent-pandan);
            padding: 10px 14px;
            border-radius: 0 12px 12px 0;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-main);
        }

        /* ================= TABEL PANDUAN TAKARAN & SUHU ================= */
        .reference-box {
            background: var(--bg-white);
            border: 1px solid var(--border-warm);
            border-radius: 24px;
            padding: 30px;
            box-shadow: var(--shadow-card);
            margin-bottom: 56px;
        }

        .ref-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            margin-top: 20px;
        }

        .table-card {
            border: 1px solid var(--border-warm);
            border-radius: 18px;
            overflow: hidden;
        }

        .table-head {
            background: var(--bg-warm-soft);
            padding: 13px 18px;
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--primary-aren);
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid var(--border-warm);
        }

        .table-head i {
            color: var(--accent-pandan-dark);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.88rem;
        }

        th, td {
            padding: 12px 18px;
            text-align: left;
            border-bottom: 1px solid var(--bg-warm-card);
        }

        th {
            background: var(--bg-page);
            color: var(--text-muted);
            font-weight: 700;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        td strong {
            color: var(--accent-caramel-dark);
        }

        /* ================= CTA BANNER ================= */
        .cta-strip {
            background: linear-gradient(120deg, #F3E8D6 0%, #E5F1E8 100%);
            border: 1px solid var(--border-warm);
            border-radius: 22px;
            padding: 28px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 60px;
        }

        .cta-strip h4 {
            font-size: 1.38rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .cta-strip p {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .cta-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-outline-warm {
            background: var(--bg-white);
            color: var(--primary-aren);
            border: 1.5px solid var(--accent-caramel);
            padding: 10px 22px;
            border-radius: 50px;
            font-size: 0.88rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.2s;
        }

        .btn-outline-warm:hover {
            background: var(--bg-warm-card);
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
            .guide-hero { grid-template-columns: 1fr; }
            .tips-grid { grid-template-columns: repeat(2, 1fr); }
            .ref-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .nav-menu { display: none; }
        }

        @media (max-width: 600px) {
            .tips-grid { grid-template-columns: 1fr; }
            .guide-hero { padding: 24px; }
            .guide-hero h2 { font-size: 1.85rem; }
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
                <a href="panduan.php" class="nav-item active">
                    <i data-lucide="graduation-cap" size="16"></i> Panduan
                </a>
                <a href="favorit.php" class="nav-item">
                    <i data-lucide="heart" size="16"></i> Favorit
                </a>
                <a href="ai-agent.php" class="nav-item">
                    <i data-lucide="sparkles" size="16"></i> AI Agent
                </a>
                <a href="tentang.php" class="nav-item">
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

    <!-- HERO PANDUAN -->
    <section class="guide-hero-wrap">
        <div class="container">
            <div class="guide-hero">
                <div>
                    <div class="badge-pill">
                        <i data-lucide="book-open-check" size="15"></i>
                        Dasar-Dasar Baking Anti-Gagal
                    </div>
                    <h2>Panduan Membuat Kue Lembut &amp; Sempurna</h2>
                    <p>
                        Pelajari prinsip penting sebelum mulai mengocok adonan—mulai dari ketepatan suhu bahan, teknik mengukus kue tradisional, hingga pengaturan suhu oven agar hasil panggangan matang merata.
                    </p>
                </div>
                <div class="hero-photo">
                    <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=700&q=80" alt="Persiapan Bahan Kue">
                </div>
            </div>
        </div>
    </section>

    <!-- 6 LANGKAH PANDUAN UTAMA -->
    <main class="container">
        <div class="section-heading">
            <h3>6 Prinsip Kunci Sukses Membuat Kue</h3>
            <p>Terapkan langkah dasar berikut sebelum mencoba resep bolu, kue kering, maupun jajanan pasar.</p>
        </div>

        <div class="tips-grid">
            <!-- Kartu 1 -->
            <article class="tip-card">
                <div class="tip-top">
                    <div class="tip-icon"><i data-lucide="thermometer" size="22"></i></div>
                    <span class="tip-number">01</span>
                </div>
                <h4>Siapkan Bahan dalam Suhu Ruang</h4>
                <p>Telur, mentega (butter), santan, dan cream cheese sebaiknya berada di suhu ruang agar mudah menyatu menjadi emulsi halus tanpa bergerindil.</p>
                <div class="tip-note">Keluarkan telur &amp; mentega dari kulkas ±30 menit sebelum mulai.</div>
            </article>

            <!-- Kartu 2 -->
            <article class="tip-card">
                <div class="tip-top">
                    <div class="tip-icon"><i data-lucide="scale" size="22"></i></div>
                    <span class="tip-number">02</span>
                </div>
                <h4>Timbang Akurat, Jangan Kira-Kira</h4>
                <p>Pembuatan kue sangat sensitif terhadap perbandingan tepung dan cairan. Gunakan timbangan digital dapur dan sendok takar standar untuk hasil konsisten.</p>
                <div class="tip-note">Ayak tepung terigu dan cokelat bubuk agar adonan lebih ringan.</div>
            </article>

            <!-- Kartu 3 -->
            <article class="tip-card">
                <div class="tip-top">
                    <div class="tip-icon"><i data-lucide="flame" size="22"></i></div>
                    <span class="tip-number">03</span>
                </div>
                <h4>Kenali Karakter Oven Kamu</h4>
                <p>Suhu tiap merek oven bisa berbeda. Panaskan oven 10–15 menit sebelumnya dan hindari membuka pintu oven pada 2/3 waktu awal pemanggangan agar bolu tidak bantat.</p>
                <div class="tip-note">Gunakan termometer oven untuk akurasi panas maksimal.</div>
            </article>

            <!-- Kartu 4 -->
            <article class="tip-card">
                <div class="tip-top">
                    <div class="tip-icon"><i data-lucide="snowflake" size="22"></i></div>
                    <span class="tip-number">04</span>
                </div>
                <h4>Dinginkan Kue Sebelum Menghias</h4>
                <p>Kue yang masih hangat akan melelehkan krim olesan maupun cokelat leleh. Tunggu hingga suhu kue benar-benar turun di rak pendingin sebelum diberi topping.</p>
                <div class="tip-note">Keluarkan bolu dari loyang setelah 5–10 menit agar tidak berkeringat.</div>
            </article>

            <!-- Kartu 5 -->
            <article class="tip-card">
                <div class="tip-top">
                    <div class="tip-icon"><i data-lucide="soup" size="22"></i></div>
                    <span class="tip-number">05</span>
                </div>
                <h4>Teknik Kukus untuk Kue Nusantara</h4>
                <p>Untuk bolu kukus, brownies kukus, atau kue lapis, pastikan air kukusan sudah mendidih banyak sebelum adonan masuk dan lapisi tutup panci dengan kain bersih.</p>
                <div class="tip-note">Kain serbet mencegah tetesan uap air jatuh merusak permukaan kue.</div>
            </article>

            <!-- Kartu 6 -->
            <article class="tip-card">
                <div class="tip-top">
                    <div class="tip-icon"><i data-lucide="sparkles" size="22"></i></div>
                    <span class="tip-number">06</span>
                </div>
                <h4>Mulai dari Resep Tanpa Oven</h4>
                <p>Belum punya oven di rumah? Banyak kue Indonesia lezat seperti klepon, kue lumpur teflon, serabi, hingga brownies kukus yang hanya memakai kompor biasa.</p>
                <div class="tip-note">Gunakan api kecil-sedang agar bagian bawah kue tidak cepat gosong.</div>
            </article>
        </div>

        <!-- TABEL REFERENSI CEPAT -->
        <section class="reference-box">
            <div class="section-heading" style="margin-bottom:0;">
                <h3>Panduan Cepat Takaran &amp; Suhu Panggang</h3>
                <p>Contekan praktis saat menakar bahan dan mengatur suhu oven di dapur.</p>
            </div>

            <div class="ref-grid">
                <!-- Tabel 1: Konversi Takaran -->
                <div class="table-card">
                    <div class="table-head">
                        <i data-lucide="utensils" size="17"></i>
                        Konversi Sendok Makan ke Gram (Perkiraan)
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Jenis Bahan</th>
                                <th>1 Sdm Peres</th>
                                <th>1 Sdt Peres</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Tepung Terigu / Maizena</td>
                                <td><strong>10 gram</strong></td>
                                <td><strong>3,5 gram</strong></td>
                            </tr>
                            <tr>
                                <td>Gula Pasir</td>
                                <td><strong>15 gram</strong></td>
                                <td><strong>5 gram</strong></td>
                            </tr>
                            <tr>
                                <td>Gula Halus / Bubuk</td>
                                <td><strong>10 gram</strong></td>
                                <td><strong>3,5 gram</strong></td>
                            </tr>
                            <tr>
                                <td>Mentega / Margarin</td>
                                <td><strong>15 gram</strong></td>
                                <td><strong>5 gram</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Tabel 2: Suhu Oven -->
                <div class="table-card">
                    <div class="table-head">
                        <i data-lucide="gauge" size="17"></i>
                        Rekomendasi Suhu Oven Berdasarkan Jenis Kue
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Jenis Kue</th>
                                <th>Suhu Oven</th>
                                <th>Estimasi Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Kue Kering (Nastar, Putri Salju)</td>
                                <td><strong>140°C – 150°C</strong></td>
                                <td>25 – 35 menit</td>
                            </tr>
                            <tr>
                                <td>Bolu Panggang / Sponge Cake</td>
                                <td><strong>165°C – 175°C</strong></td>
                                <td>35 – 45 menit</td>
                            </tr>
                            <tr>
                                <td>Brownies Panggang / Cookies</td>
                                <td><strong>170°C – 180°C</strong></td>
                                <td>20 – 30 menit</td>
                            </tr>
                            <tr>
                                <td>Chiffon Cake</td>
                                <td><strong>160°C</strong></td>
                                <td>45 – 55 menit</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- CTA KE RESEP & AI AGENT -->
        <div class="cta-strip">
            <div>
                <h4>Sudah siap praktik membuat kue pertama?</h4>
                <p>Pilih resep kue Indonesia favoritmu atau konsultasikan bahan yang ada di dapur bersama AI Agent.</p>
            </div>
            <div class="cta-actions">
                <a href="resep.php" class="btn-login">
                    <i data-lucide="book-open" size="16"></i> Jelajahi Resep
                </a>
                <a href="ai-agent.php" class="btn-outline-warm">
                    <i data-lucide="sparkles" size="16"></i> Tanya AI Agent
                </a>
            </div>
        </div>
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
                <span>&copy; <?php echo date('Y'); ?> Resepin — Data resep dirujuk dari sumber terpercaya di halaman Tentang.</span>
                <a href="#top" class="scroll-top" title="Kembali ke atas">
                    <i data-lucide="arrow-up" size="16"></i>
                </a>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>