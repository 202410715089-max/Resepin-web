<?php
// File: includes/footer.php
$kontak_pemilik = [
    'wa_nomor'  => '6281234567890', // Ganti dengan nomor WA kamu (format 628...)
    'wa_pesan'  => 'Halo Admin Resepin, saya ingin bertanya seputar resep kue Indonesia!',
    'instagram' => 'https://www.instagram.com/resepin.id', // Ganti link IG kamu
    'tiktok'    => 'https://www.tiktok.com/@resepin.id'      // Ganti link TikTok kamu
];

$link_wa = "https://wa.me/" . $kontak_pemilik['wa_nomor'] . "?text=" . urlencode($kontak_pemilik['wa_pesan']);

$logo_footer = '';
foreach ([
    'assets/img/logo.png',
    'assets/img/logo.webp',
    'assets/img/logo.jpg',
    'assets/img/logo.jpeg',
    'logo.png',
    'logo.webp',
    'logo.jpg'
] as $kandidat) {
    if (file_exists(dirname(__DIR__) . '/' . $kandidat)) {
        $logo_footer = $kandidat;
        break;
    }
}
?>

<style>
    .footer-resepin {
        background: #3B2314;
        color: #FAF6EE;
        padding: 24px 0;
        margin-top: auto;
        border-top: 1px solid #4F311E;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    .footer-resepin-inner {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
    }
    .footer-brand-box {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .footer-brand-box img {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: contain;
        background: #FAF6EE;
        padding: 2px;
        border: 1.5px solid #D9A76A;
        flex-shrink: 0;
    }
    .footer-brand-box strong {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 1.35rem;
        font-weight: 700;
        display: block;
        line-height: 1.1;
        color: #FFFDF9;
    }
    .footer-brand-box small {
        font-size: 0.75rem;
        color: #E8D9C5;
    }
    .footer-contact-group {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .footer-contact-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #FAF6EE;
    }
    .sosmed-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #FFFDF9;
        color: #3B2314;
        padding: 8px 15px;
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: transform 0.2s, background 0.2s, color 0.2s;
        box-shadow: 0 3px 10px rgba(42, 25, 14, 0.18);
    }
    .sosmed-pill svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }
    .sosmed-pill.wa:hover { background: #2E6F40; color: #FFFDF9; transform: translateY(-2px); }
    .sosmed-pill.ig:hover { background: #C47A36; color: #FFFDF9; transform: translateY(-2px); }
    .sosmed-pill.tt:hover { background: #225430; color: #FFFDF9; transform: translateY(-2px); }
    .footer-right-box {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 0.82rem;
        color: #E5D3BE;
    }
    .btn-scroll-top {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #2E6F40;
        color: #FFFDF9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: background 0.2s, transform 0.2s;
    }
    .btn-scroll-top:hover { background: #225430; transform: translateY(-2px); }
</style>

<footer class="footer-resepin">
    <div class="footer-resepin-inner">
        <div class="footer-brand-box">
            <?php if ($logo_footer !== ''): ?>
                <img src="<?php echo htmlspecialchars($logo_footer); ?>" alt="Logo Resepin Kue">
            <?php endif; ?>
            <div>
                <strong>Resepin</strong>
                <small>Resep dan Panduan Membuat Kue Indonesia</small>
            </div>
        </div>

        <div class="footer-contact-group">
            <span class="footer-contact-label">Hubungi Kami:</span>

            <a href="<?php echo htmlspecialchars($link_wa); ?>" target="_blank" rel="noopener noreferrer" class="sosmed-pill wa" title="Chat WhatsApp Pemilik Web">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.459 3.473 1.332 4.986L2 22l5.188-1.361a9.93 9.93 0 0 0 4.843 1.258h.004c5.515 0 9.969-4.454 9.969-9.969A9.93 9.93 0 0 0 19.08 4.92 9.91 9.91 0 0 0 12.031 2zm5.816 14.277c-.246.693-1.434 1.326-1.992 1.408-.508.076-1.152.108-1.859-.117-.43-.137-.98-.32-1.686-.625-2.967-1.281-4.904-4.268-5.053-4.467-.148-.199-1.207-1.605-1.207-3.062 0-1.457.764-2.174 1.035-2.471.271-.297.592-.371.789-.371.197 0 .395.002.568.01.182.008.426-.069.666.508.246.592.838 2.047.912 2.195.074.148.123.32.025.518-.099.197-.148.32-.296.494-.148.174-.312.389-.445.521-.148.148-.303.309-.13.605.174.297.771 1.271 1.656 2.06 1.137 1.014 2.096 1.328 2.393 1.477.297.148.471.123.645-.074.174-.197.742-.865.94-1.162.197-.297.395-.247.666-.148.271.099 1.729.816 2.025.965.297.148.494.222.568.346.074.123.074.715-.172 1.408z"/></svg>
                <span>WhatsApp</span>
            </a>

            <a href="<?php echo htmlspecialchars($kontak_pemilik['instagram']); ?>" target="_blank" rel="noopener noreferrer" class="sosmed-pill ig" title="Instagram Pemilik Web">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                <span>Instagram</span>
            </a>

            <a href="<?php echo htmlspecialchars($kontak_pemilik['tiktok']); ?>" target="_blank" rel="noopener noreferrer" class="sosmed-pill tt" title="TikTok Pemilik Web">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                <span>TikTok</span>
            </a>
        </div>

        <div class="footer-right-box">
            <span>&copy; <?php echo date('Y'); ?> Resepin. Semua hak cipta dilindungi.</span>
            <a href="#top" class="btn-scroll-top" title="Kembali ke atas">
                <i data-lucide="arrow-up" size="17"></i>
            </a>
        </div>
    </div>
</footer>