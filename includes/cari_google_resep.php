<?php
// File: includes/cari_google_resep.php

const RESEPIN_GOOGLE_API_KEY = ''; // Isi dengan Google API Key kamu (opsional)
const RESEPIN_GOOGLE_CX      = ''; // Isi dengan Search Engine ID / cx kamu (opsional)

function cariResepDariGoogle($query, $limit = 6, $apiKey = RESEPIN_GOOGLE_API_KEY, $cx = RESEPIN_GOOGLE_CX) {
    $query = trim((string) $query);
    if ($query === '' || empty($apiKey) || empty($cx)) {
        return [];
    }

    $limit = min(10, max(1, (int) $limit));
    $cacheDir = __DIR__ . '/../cache';
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0777, true);
    }

    $cacheFile = $cacheDir . '/gsearch_' . md5($query . '_' . $limit) . '.json';
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 86400) {
        $cached = json_decode((string) file_get_contents($cacheFile), true);
        if (is_array($cached)) {
            return $cached;
        }
    }

    $url = 'https://www.googleapis.com/customsearch/v1?' . http_build_query([
        'key' => $apiKey,
        'cx'  => $cx,
        'q'   => 'resep kue ' . $query,
        'num' => $limit,
        'hl'  => 'id'
    ]);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    $raw  = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($code !== 200 || $raw === false) {
        return [];
    }

    $data = json_decode($raw, true);
    $hasil = [];

    foreach (($data['items'] ?? []) as $idx => $item) {
        $pagemap = $item['pagemap'] ?? [];
        $gambar  = $pagemap['cse_image'][0]['src']
            ?? ($pagemap['cse_thumbnail'][0]['src'] ?? '');
        $link    = (string) ($item['link'] ?? '');
        $host    = parse_url($link, PHP_URL_HOST) ?: 'Google Search';
        $snippet = trim((string) ($item['snippet'] ?? ''));

        $hasil[] = [
            'id'         => 9000 + $idx,
            'judul'      => (string) ($item['title'] ?? 'Resep dari Google'),
            'kategori'   => 'Luar Katalog (Google)',
            'waktu'      => '30–45 menit',
            'gambar'     => (string) $gambar,
            'sumber_url' => $link,
            'sumber_web' => preg_replace('/^www\./', '', (string) $host),
            'ringkasan'  => $snippet !== '' ? $snippet : 'Dirujuk dari hasil pencarian Google.',
            'bahan'      => ['Lihat takaran & bahan pada sumber rujukan'],
            'langkah'    => ['Buka tautan sumber rujukan untuk langkah lengkap']
        ];
    }

    if (is_dir($cacheDir)) {
        @file_put_contents($cacheFile, json_encode($hasil));
    }

    return $hasil;
}