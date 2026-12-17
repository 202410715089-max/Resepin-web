<?php
// File: unduh_foto_asli.php
// Jalankan di browser: http://localhost/resepin/unduh_foto_asli.php
set_time_limit(0);
ini_set('memory_limit', '256M');

require_once 'includes/data_resep.php';

$target_dir = __DIR__ . '/assets/img/resep';
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// Hapus file lama jika ada
foreach (glob($target_dir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE) as $f) {
    @unlink($f);
}

function ambilHttp($url, $referer = 'https://www.bing.com/') {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_REFERER => $referer,
        CURLOPT_HTTPHEADER => [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
            'Accept-Language: id-ID,id;q=0.9,en-US;q=0.8'
        ],
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36'
    ]);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($code === 200 && $res) ? $res : false;
}

// Cari foto kue asli sesuai nama kue dari Bing Images (filter foto asli, bukan ikon/grafik)
function cariFotoSesuaiNamaKue($judul, &$terpakai) {
    $query = urlencode('resep "' . $judul . '" kue');
    $url = "https://www.bing.com/images/search?q={$query}&qft=+filterui:photo-photo+filterui:imagesize-medium&form=IRFLTR";
    $html = ambilHttp($url);

    if ($html && preg_match_all('/murl&quot;:&quot;(https?:\/\/[^&]+\.(?:jpg|jpeg|png|webp))&quot;/i', $html, $matches)) {
        foreach ($matches[1] as $img_url) {
            if (in_array($img_url, $terpakai, true)) continue;
            // Hindari situs yang sering memblokir download langsung atau watermark besar
            if (preg_match('/(shutterstock|istockphoto|alamy|depositphotos|123rf|dreamstime|vectorstock)/i', $img_url)) continue;

            $bin = ambilHttp($img_url, 'https://www.bing.com/');
            if ($bin && strlen($bin) > 8000) {
                $info = @getimagesizefromstring($bin);
                // Pastikan benar-benar file gambar valid dengan lebar minimal 250px
                if ($info && $info[0] >= 250 && $info[1] >= 180) {
                    $terpakai[] = $img_url;
                    return $bin;
                }
            }
        }
    }
    return false;
}

header('Content-Type: text/html; charset=utf-8');
echo "<!DOCTYPE html><html><head><title>Unduh 200 Foto Kue Sesuai Nama</title>
<style>
body{font-family:sans-serif;background:#FFF7F8;color:#4A2525;padding:24px;max-width:840px;margin:auto;}
.log{background:#fff;border:1px solid #F5D5DD;border-radius:16px;padding:18px;max-height:500px;overflow-y:auto;font-size:13px;line-height:1.7;}
.ok{color:#1b7a43;font-weight:600;} .warn{color:#b06d00;}
.btn{display:inline-block;margin-top:16px;background:#C84B6B;color:#fff;padding:10px 22px;border-radius:50px;text-decoration:none;font-weight:700;}
</style></head><body>";
echo "<h2>Mengunduh 200 Foto Kue Asli Sesuai Nama Resep</h2>";
echo "<p>Setiap nama kue dicari langsung fotonya dan disimpan ke <code>assets/img/resep/</code>...</p><div class='log'>";
@ob_flush(); @flush();

$terpakai = [];
$berhasil = 0;

foreach ($resep_indonesia as $r) {
    $id = $r['id'];
    $judul = $r['judul'];
    $file_tujuan = "{$target_dir}/{$id}.jpg";

    $binary = cariFotoSesuaiNamaKue($judul, $terpakai);

    // Jika pencarian spesifik gagal, ambil foto cadangan kategorinya agar tetap tidak kosong
    if (!$binary) {
        $binary = ambilHttp($r['gambar']);
        $status = "<span class='warn'>(foto kategori)</span>";
    } else {
        $status = "<span class='ok'>(foto asli sesuai nama kue!)</span>";
    }

    if ($binary && strlen($binary) > 3000) {
        file_put_contents($file_tujuan, $binary);
        $berhasil++;
        echo "<div>[{$id}/200] <strong>{$judul}</strong> &rarr; {$id}.jpg {$status}</div>";
    }

    @ob_flush(); @flush();
    usleep(100000);
}

echo "</div><h3>Selesai! {$berhasil} foto kue berhasil disimpan ke <code>assets/img/resep/</code>.</h3>";
echo "<a href='resep.php' class='btn'>Lihat Hasil Foto Kue Sesuai Nama di Halaman Resep &rarr;</a>";
echo "</body></html>";
?>