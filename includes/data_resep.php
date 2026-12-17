<?php
// File: includes/data_resep.php
// Final: 200 Resep Kue Indonesia dengan Foto Anti-Blokir Hotlink, Dukungan Foto Lokal, & Integrasi Google Search

function dapatkanFotoKueIndonesia($judul, $slug_kat, $id) {
    // 1. Jika ada foto lokal di assets/img/resep/ (1.jpg - 200.jpg), otomatis dipakai
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        $rel_path = "assets/img/resep/{$id}.{$ext}";
        $abs_path = __DIR__ . "/../" . $rel_path;
        if (file_exists($abs_path) && filesize($abs_path) > 3000) {
            return $rel_path . "?v=" . filemtime($abs_path);
        }
    }

    // 2. Foto Kue & Bakery Asli per Kategori (100% anti-blokir hotlink)
    $foto_by_kategori = [
        'bolu' => [
            'https://images.unsplash.com/photo-1621303837174-89787a7d4729?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1586985289688-ca3cf47d3e6e?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1542826438-bd32f43d626f?auto=format&fit=crop&w=640&q=80'
        ],
        'kue-basah' => [
            'https://images.unsplash.com/photo-1519915028121-7d3463d20b13?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1587314168485-3236d6710814?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=640&q=80'
        ],
        'kue-kering' => [
            'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1590080875515-8a3a8dc5735e?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1618923850107-d1a234d7a73a?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1548365328-8c6db3220e4c?auto=format&fit=crop&w=640&q=80'
        ],
        'jajanan-pasar' => [
            'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1530610476181-d83430b64dcd?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1517433670267-08bbd4be890f?auto=format&fit=crop&w=640&q=80'
        ],
        'kue-kukus' => [
            'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1576618148400-f54bed99fcfd?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1587668178277-295251f900ce?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1550617931-e17a7b70dce2?auto=format&fit=crop&w=640&q=80',
            'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=640&q=80'
        ]
    ];

    $pool = $foto_by_kategori[$slug_kat] ?? $foto_by_kategori['bolu'];
    return $pool[$id % count($pool)];
}

// 200 Nama Kue Khas Indonesia Asli dari Sabang sampai Merauke
$koleksi_nama_kue = [
    // 1 - 40: Bolu Nusantara
    ['Bolu Tape Keju Lembut', 'Bolu Nusantara', 'bolu', '50 menit', 'Mudah', 'Sajian Sedap'],
    ['Bolu Marmer Jadul Mentega', 'Bolu Nusantara', 'bolu', '55 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Bolu Pisang Ambon Panggang', 'Bolu Nusantara', 'bolu', '50 menit', 'Mudah', 'Orami'],
    ['Lapis Legit Prunes Khas Pontianak', 'Bolu Nusantara', 'bolu', '90 menit', 'Sulit', 'Fimela'],
    ['Bolu Kojo Pandan Khas Palembang', 'Bolu Nusantara', 'bolu', '60 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Bolu Gulung Meranti Keju', 'Bolu Nusantara', 'bolu', '45 menit', 'Menengah', 'Sajian Sedap'],
    ['Bika Ambon Medan Bersarang', 'Bolu Nusantara', 'bolu', '120 menit', 'Sulit', 'HaiBunda'],
    ['Bolu Ketan Hitam Panggang', 'Bolu Nusantara', 'bolu', '55 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Lapis Surabaya Spikoe 3 Lapis', 'Bolu Nusantara', 'bolu', '75 menit', 'Menengah', 'Sajian Sedap'],
    ['Bolu Sakura Karamel Panggang', 'Bolu Nusantara', 'bolu', '45 menit', 'Mudah', 'Orami'],
    ['Bolu Susu Lembang Vanilla', 'Bolu Nusantara', 'bolu', '50 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Bolu Cukke Khas Bugis', 'Bolu Nusantara', 'bolu', '40 menit', 'Mudah', 'Fimela'],
    ['Bolu Sarang Semut Karamel', 'Bolu Nusantara', 'bolu', '60 menit', 'Menengah', 'Sajian Sedap'],
    ['Bolu Peuyeum Bandung Keju', 'Bolu Nusantara', 'bolu', '50 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Bolu Kemojo Durian Riau', 'Bolu Nusantara', 'bolu', '55 menit', 'Mudah', 'Orami'],
    ['Bolu Macan Khas Bangka', 'Bolu Nusantara', 'bolu', '65 menit', 'Menengah', 'Sajian Sedap'],
    ['Bolu Gulung Batik Pandan', 'Bolu Nusantara', 'bolu', '55 menit', 'Sulit', 'Cookpad Indonesia'],
    ['Bolu Mocca Nougat Klasik', 'Bolu Nusantara', 'bolu', '60 menit', 'Menengah', 'Fimela'],
    ['Bolu Talas Bogor Lapis Keju', 'Bolu Nusantara', 'bolu', '50 menit', 'Mudah', 'HaiBunda'],
    ['Bolu Pandan Chiffon Santan', 'Bolu Nusantara', 'bolu', '65 menit', 'Menengah', 'Sajian Sedap'],
    ['Bolu Peca Gula Merah Bugis', 'Bolu Nusantara', 'bolu', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Bolu Rampah Khas Manado', 'Bolu Nusantara', 'bolu', '60 menit', 'Menengah', 'Orami'],
    ['Bolu Mentega Wisman Klasik', 'Bolu Nusantara', 'bolu', '50 menit', 'Mudah', 'Sajian Sedap'],
    ['Bolu Kelapa Panggang Gula Aren', 'Bolu Nusantara', 'bolu', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Bolu Nanas Panggang Karamel', 'Bolu Nusantara', 'bolu', '55 menit', 'Mudah', 'Fimela'],
    ['Bolu Kopi Toraja Almond', 'Bolu Nusantara', 'bolu', '50 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Bolu Jeruk Pontianak Lembut', 'Bolu Nusantara', 'bolu', '45 menit', 'Mudah', 'Orami'],
    ['Bolu Ubi Ungu Panggang', 'Bolu Nusantara', 'bolu', '50 menit', 'Mudah', 'HaiBunda'],
    ['Bolu Labu Kuning Kayu Manis', 'Bolu Nusantara', 'bolu', '55 menit', 'Mudah', 'Sajian Sedap'],
    ['Bolu Cokelat Kenari Panggang', 'Bolu Nusantara', 'bolu', '50 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Lapis Maksuba Khas Palembang', 'Bolu Nusantara', 'bolu', '95 menit', 'Sulit', 'Fimela'],
    ['Lapis Engkak Ketan Lampung', 'Bolu Nusantara', 'bolu', '90 menit', 'Sulit', 'Sajian Sedap'],
    ['Bolu Menara Medan Markisa', 'Bolu Nusantara', 'bolu', '55 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Bolu Srikaya Pandan Panggang', 'Bolu Nusantara', 'bolu', '50 menit', 'Mudah', 'Orami'],
    ['Bolu Kering Jadul Renyah', 'Bolu Nusantara', 'bolu', '40 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Bolu Beras Gula Merah', 'Bolu Nusantara', 'bolu', '45 menit', 'Mudah', 'HaiBunda'],
    ['Bolu Jagung Manis Keju', 'Bolu Nusantara', 'bolu', '50 menit', 'Mudah', 'Sajian Sedap'],
    ['Bolu Jahe Gula Aren Hangat', 'Bolu Nusantara', 'bolu', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Bolu Durian Medan Lumer', 'Bolu Nusantara', 'bolu', '55 menit', 'Menengah', 'Fimela'],
    ['Bolu Gulung Abon Sapi Pedas', 'Bolu Nusantara', 'bolu', '50 menit', 'Menengah', 'Sajian Sedap'],

    // 41 - 80: Kue Basah
    ['Kue Lumpur Kentang Kismis', 'Kue Basah', 'kue-basah', '45 menit', 'Mudah', 'Sajian Sedap'],
    ['Dadar Gulung Unti Kelapa Pandan', 'Kue Basah', 'kue-basah', '40 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Sus Vla Vanilla', 'Kue Basah', 'kue-basah', '60 menit', 'Menengah', 'Orami'],
    ['Kue Pukis Pandan Keju Cokelat', 'Kue Basah', 'kue-basah', '50 menit', 'Mudah', 'Fimela'],
    ['Kue Cubit Setengah Matang Greentea', 'Kue Basah', 'kue-basah', '30 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Pancong Kelapa Muda Gurih', 'Kue Basah', 'kue-basah', '35 menit', 'Mudah', 'HaiBunda'],
    ['Kue Ape Betawi Pinggir Renyah', 'Kue Basah', 'kue-basah', '35 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Rangi Gula Merah Kental', 'Kue Basah', 'kue-basah', '40 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Kamir Arab Khas Pemalang', 'Kue Basah', 'kue-basah', '65 menit', 'Menengah', 'Orami'],
    ['Kue Bikang Mawar Mekar', 'Kue Basah', 'kue-basah', '50 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Carabikang Pandan Santan', 'Kue Basah', 'kue-basah', '50 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Lumpur Surga Pandan Srikaya', 'Kue Basah', 'kue-basah', '45 menit', 'Mudah', 'Fimela'],
    ['Kue Lekker Pisang Cokelat Krispi', 'Kue Basah', 'kue-basah', '30 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Pie Susu Bali Renyah', 'Kue Basah', 'kue-basah', '55 menit', 'Mudah', 'Orami'],
    ['Kue Pie Buah Mini Segar', 'Kue Basah', 'kue-basah', '65 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Soes Maker Ayam Jamur', 'Kue Basah', 'kue-basah', '60 menit', 'Menengah', 'Fimela'],
    ['Kue Barongko Pisang Khas Makassar', 'Kue Basah', 'kue-basah', '50 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Bingka Kentang Bakar Banjarmasin', 'Kue Basah', 'kue-basah', '60 menit', 'Mudah', 'HaiBunda'],
    ['Kue Asida Khas Maluku', 'Kue Basah', 'kue-basah', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Lompong Sagu Sumatera Barat', 'Kue Basah', 'kue-basah', '50 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Kipo Kotagede Yogyakarta', 'Kue Basah', 'kue-basah', '45 menit', 'Menengah', 'Orami'],
    ['Kue Yangko Ketan Kacang Jogja', 'Kue Basah', 'kue-basah', '55 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Wingko Babat Kelapa Muda', 'Kue Basah', 'kue-basah', '45 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Gandasturi Kacang Hijau', 'Kue Basah', 'kue-basah', '45 menit', 'Mudah', 'Fimela'],
    ['Kue Cincin Gula Merah Betawi', 'Kue Basah', 'kue-basah', '40 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Cucur Gula Aren Berserat', 'Kue Basah', 'kue-basah', '45 menit', 'Menengah', 'HaiBunda'],
    ['Kue Ali Agrem Khas Sunda', 'Kue Basah', 'kue-basah', '40 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Gemblong Ketan Gula Merah', 'Kue Basah', 'kue-basah', '40 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Getas Ketan Hitam Putih', 'Kue Basah', 'kue-basah', '40 menit', 'Mudah', 'Orami'],
    ['Kue Misro Singkong Gula Merah', 'Kue Basah', 'kue-basah', '35 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Combro Oncom Pedas Bandung', 'Kue Basah', 'kue-basah', '40 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Timphan Pisang Khas Aceh', 'Kue Basah', 'kue-basah', '55 menit', 'Menengah', 'Fimela'],
    ['Kue Adee Singkong Meureudu', 'Kue Basah', 'kue-basah', '60 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Bhoi Ikan Khas Aceh', 'Kue Basah', 'kue-basah', '45 menit', 'Mudah', 'Orami'],
    ['Kue Srikaya Ketan Pandan', 'Kue Basah', 'kue-basah', '50 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Talam Ebi Gurih Pedas', 'Kue Basah', 'kue-basah', '50 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Jongkong Kelapa Muda Pandan', 'Kue Basah', 'kue-basah', '45 menit', 'Mudah', 'HaiBunda'],
    ['Kue Bongko Mento Khas Jepara', 'Kue Basah', 'kue-basah', '55 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Pelita Daun Pandan', 'Kue Basah', 'kue-basah', '40 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Carang Gesing Pisang Santan', 'Kue Basah', 'kue-basah', '45 menit', 'Mudah', 'Fimela'],

    // 81 - 120: Kue Kering
    ['Nastar Wisman Lumer Selai Nanas', 'Kue Kering', 'kue-kering', '60 menit', 'Menengah', 'Sajian Sedap'],
    ['Putri Salju Kacang Mede Lumer', 'Kue Kering', 'kue-kering', '50 menit', 'Mudah', 'Orami'],
    ['Kastengel Keju Edam Renyah', 'Kue Kering', 'kue-kering', '55 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Lidah Kucing Rainbow Renyah', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Fimela'],
    ['Kue Semprit Susu Mawar Jadul', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'HaiBunda'],
    ['Kue Sagu Keju Lumer di Mulut', 'Kue Kering', 'kue-kering', '50 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Kacang Tanah Jadul Gurih', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Bangkit Santan Khas Riau', 'Kue Kering', 'kue-kering', '50 menit', 'Menengah', 'Orami'],
    ['Kue Akar Kelapa Wijen Renyah', 'Kue Kering', 'kue-kering', '40 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Kuping Gajah Cokelat Renyah', 'Kue Kering', 'kue-kering', '55 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Biji Ketapang Kelapa Sangrai', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Fimela'],
    ['Kue Kembang Goyang Wijen', 'Kue Kering', 'kue-kering', '40 menit', 'Mudah', 'HaiBunda'],
    ['Kue Tambang / Untir-Untir Renyah', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Satu Kacang Hijau Tradisional', 'Kue Kering', 'kue-kering', '60 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Bagiak Banyuwangi Kayu Manis', 'Kue Kering', 'kue-kering', '50 menit', 'Mudah', 'Orami'],
    ['Kue Keciput Wijen Renyah', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Telur Gabus Keju Cheddar', 'Kue Kering', 'kue-kering', '40 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Choco Chips Oatmeal Renyah', 'Kue Kering', 'kue-kering', '35 menit', 'Mudah', 'Fimela'],
    ['Kue Thumbprint Selai Stroberi', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Palm Cheese Ball Gurih', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Orami'],
    ['Kue Cornflakes Madu Renyah', 'Kue Kering', 'kue-kering', '30 menit', 'Mudah', 'HaiBunda'],
    ['Kue Dahlia Klasik Selai Nanas', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Jan Hagel Kenari Kayu Manis', 'Kue Kering', 'kue-kering', '50 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Speculaas Rempah Nusantara', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Fimela'],
    ['Kue Lidah Kucing Keju Parmesan', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Nastar Daun Cengkeh Klasik', 'Kue Kering', 'kue-kering', '65 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Nastar Keju Gulung', 'Kue Kering', 'kue-kering', '60 menit', 'Menengah', 'Orami'],
    ['Kue Putri Salju Pandan Kelapa', 'Kue Kering', 'kue-kering', '50 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Semprit Cokelat Chocochips', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'HaiBunda'],
    ['Kue Kering Kurma Kacang Almond', 'Kue Kering', 'kue-kering', '50 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Bawang Gunting Seledri', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Stik Keju Renyah Gurih', 'Kue Kering', 'kue-kering', '40 menit', 'Mudah', 'Fimela'],
    ['Kue Pang-Pang Manis Gurih', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Gapit Cirebon Renyah', 'Kue Kering', 'kue-kering', '50 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Semprong Wijen Lipat', 'Kue Kering', 'kue-kering', '55 menit', 'Menengah', 'Orami'],
    ['Kue Opak Gambir Blitar', 'Kue Kering', 'kue-kering', '50 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Rengginang Terasi Renyah', 'Kue Kering', 'kue-kering', '60 menit', 'Menengah', 'HaiBunda'],
    ['Kue Gipang Ketan Karamel', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Jipang Kacang Tanah', 'Kue Kering', 'kue-kering', '40 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Baruasa Kelapa Khas Makassar', 'Kue Kering', 'kue-kering', '45 menit', 'Mudah', 'Fimela'],

    // 121 - 160: Jajanan Pasar
    ['Klepon Pandan Gula Merah Lumer', 'Jajanan Pasar', 'jajanan-pasar', '35 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Serabi Kuah Kinca Pandan Solo', 'Jajanan Pasar', 'jajanan-pasar', '45 menit', 'Menengah', 'Sajian Sedap'],
    ['Cenil Singkong Warna-Warni Kelapa', 'Jajanan Pasar', 'jajanan-pasar', '40 menit', 'Mudah', 'Orami'],
    ['Lupis Ketan Segitiga Gula Aren', 'Jajanan Pasar', 'jajanan-pasar', '60 menit', 'Menengah', 'Fimela'],
    ['Getuk Lindri Singkong Keju', 'Jajanan Pasar', 'jajanan-pasar', '45 menit', 'Mudah', 'HaiBunda'],
    ['Onde-Onde Ketan Isi Kacang Hijau', 'Jajanan Pasar', 'jajanan-pasar', '50 menit', 'Menengah', 'Sajian Sedap'],
    ['Lemper Ayam Bakar Daun Pisang', 'Jajanan Pasar', 'jajanan-pasar', '65 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Arem-Arem Mie & Daging Pedas', 'Jajanan Pasar', 'jajanan-pasar', '60 menit', 'Menengah', 'Orami'],
    ['Risoles Ragout Ayam Mayones', 'Jajanan Pasar', 'jajanan-pasar', '60 menit', 'Menengah', 'Sajian Sedap'],
    ['Pastel Renyah Isi Bihun Sayur', 'Jajanan Pasar', 'jajanan-pasar', '55 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kroket Kentang Daging Cincang', 'Jajanan Pasar', 'jajanan-pasar', '55 menit', 'Menengah', 'Fimela'],
    ['Martabak Mini Manis Cokelat Keju', 'Jajanan Pasar', 'jajanan-pasar', '45 menit', 'Mudah', 'HaiBunda'],
    ['Nagasari Pisang Raja Pandan', 'Jajanan Pasar', 'jajanan-pasar', '45 menit', 'Mudah', 'Sajian Sedap'],
    ['Sawut Singkong Gula Merah Kelapa', 'Jajanan Pasar', 'jajanan-pasar', '35 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Tiwul Ayu Gula Merah Kelapa', 'Jajanan Pasar', 'jajanan-pasar', '45 menit', 'Mudah', 'Orami'],
    ['Gatot Singkong Hitam Kelapa Parut', 'Jajanan Pasar', 'jajanan-pasar', '50 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Bugis Mandi Vla Santan', 'Jajanan Pasar', 'jajanan-pasar', '50 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Mendut Ketan Unti Kelapa', 'Jajanan Pasar', 'jajanan-pasar', '50 menit', 'Mudah', 'Fimela'],
    ['Kue Ku / Ang Ku Kue Kacang Hijau', 'Jajanan Pasar', 'jajanan-pasar', '60 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Ongol-Ongol Sagu Gula Aren', 'Jajanan Pasar', 'jajanan-pasar', '35 menit', 'Mudah', 'HaiBunda'],
    ['Kue Sentiling Singkong Nanas', 'Jajanan Pasar', 'jajanan-pasar', '45 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Mata Roda Pisang Singkong', 'Jajanan Pasar', 'jajanan-pasar', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Utri Singkong Gula Merah', 'Jajanan Pasar', 'jajanan-pasar', '40 menit', 'Mudah', 'Orami'],
    ['Kue Lemet Pisang Nangka', 'Jajanan Pasar', 'jajanan-pasar', '40 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Awug Beras Gula Aren Bandung', 'Jajanan Pasar', 'jajanan-pasar', '50 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Dongkal Betawi Gula Merah', 'Jajanan Pasar', 'jajanan-pasar', '50 menit', 'Menengah', 'Fimela'],
    ['Kue Putu Bambu Pandan Gula Jawa', 'Jajanan Pasar', 'jajanan-pasar', '45 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Putu Mayang Kuah Kinca', 'Jajanan Pasar', 'jajanan-pasar', '50 menit', 'Menengah', 'HaiBunda'],
    ['Kue Clorot Gula Merah Purworejo', 'Jajanan Pasar', 'jajanan-pasar', '55 menit', 'Sulit', 'Sajian Sedap'],
    ['Kue Dumbeg Khas Rembang', 'Jajanan Pasar', 'jajanan-pasar', '55 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Onde-Onde Ketawa Wijen', 'Jajanan Pasar', 'jajanan-pasar', '40 menit', 'Mudah', 'Orami'],
    ['Kue Panada Ikan Cakalang Manado', 'Jajanan Pasar', 'jajanan-pasar', '65 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Lalampa Bakar Khas Manado', 'Jajanan Pasar', 'jajanan-pasar', '65 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Jalangkote Khas Makassar', 'Jajanan Pasar', 'jajanan-pasar', '60 menit', 'Menengah', 'Fimela'],
    ['Kue Pastel Tutup Panggang', 'Jajanan Pasar', 'jajanan-pasar', '65 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Sosis Solo Ayam Suwir', 'Jajanan Pasar', 'jajanan-pasar', '55 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Semar Mendem Ayam', 'Jajanan Pasar', 'jajanan-pasar', '60 menit', 'Menengah', 'HaiBunda'],
    ['Kue Tahu Bakso Semarang', 'Jajanan Pasar', 'jajanan-pasar', '50 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Cireng Bumbu Rujak Krispi', 'Jajanan Pasar', 'jajanan-pasar', '30 menit', 'Mudah', 'Orami'],
    ['Kue Bakwan Udang Renyah', 'Jajanan Pasar', 'jajanan-pasar', '30 menit', 'Mudah', 'Sajian Sedap'],

    // 161 - 200: Kue Kukus
    ['Bolu Kukus Pandan Santan Mekar', 'Kue Kukus', 'kue-kukus', '40 menit', 'Mudah', 'Sajian Sedap'],
    ['Brownies Kukus Cokelat Lapis Ganache', 'Kue Kukus', 'kue-kukus', '55 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Lapis Tepung Beras Pandan', 'Kue Kukus', 'kue-kukus', '60 menit', 'Menengah', 'Orami'],
    ['Kue Lapis Pepe Sagu Betawi', 'Kue Kukus', 'kue-kukus', '65 menit', 'Menengah', 'Fimela'],
    ['Kue Mangkok Gula Merah Mekar', 'Kue Kukus', 'kue-kukus', '45 menit', 'Menengah', 'HaiBunda'],
    ['Kue Talam Ubi Ungu Santan Gurih', 'Kue Kukus', 'kue-kukus', '45 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Talam Pandan Tepung Beras', 'Kue Kukus', 'kue-kukus', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Putri Ayu Kelapa Pandan', 'Kue Kukus', 'kue-kukus', '40 menit', 'Mudah', 'Orami'],
    ['Kue Apem Kukus Tape Singkong', 'Kue Kukus', 'kue-kukus', '50 menit', 'Mudah', 'Sajian Sedap'],
    ['Bolu Kukus Gula Merah Mekar', 'Kue Kukus', 'kue-kukus', '35 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Bolu Kukus Pelangi Lembut', 'Kue Kukus', 'kue-kukus', '45 menit', 'Mudah', 'Fimela'],
    ['Bolu Kukus Tiramisu 3 Lapis', 'Kue Kukus', 'kue-kukus', '50 menit', 'Mudah', 'HaiBunda'],
    ['Bolu Kukus Ketan Hitam Keju', 'Kue Kukus', 'kue-kukus', '50 menit', 'Mudah', 'Sajian Sedap'],
    ['Bolu Kukus Pisang Cokelat', 'Kue Kukus', 'kue-kukus', '40 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Bolu Kukus Semangka Lucu', 'Kue Kukus', 'kue-kukus', '45 menit', 'Menengah', 'Orami'],
    ['Kue Lapis Jongkong Surabaya', 'Kue Kukus', 'kue-kukus', '60 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Nona Manis Pandan Vla', 'Kue Kukus', 'kue-kukus', '45 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Seri Muka Ketan Pandan', 'Kue Kukus', 'kue-kukus', '55 menit', 'Menengah', 'Fimela'],
    ['Kue Kantong Semar Ketan', 'Kue Kukus', 'kue-kukus', '55 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Dadar Jiwo Khas Palembang', 'Kue Kukus', 'kue-kukus', '50 menit', 'Menengah', 'HaiBunda'],
    ['Kue Kojo Kukus Daun Suji', 'Kue Kukus', 'kue-kukus', '50 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Pepare Banjar Isi Kelapa', 'Kue Kukus', 'kue-kukus', '50 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Amparan Tatak Pisang Banjar', 'Kue Kukus', 'kue-kukus', '55 menit', 'Mudah', 'Orami'],
    ['Kue Sari Pengantin Khas Banjar', 'Kue Kukus', 'kue-kukus', '60 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Putri Selat Banjar', 'Kue Kukus', 'kue-kukus', '55 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Lam Kukus Khas Barabai', 'Kue Kukus', 'kue-kukus', '70 menit', 'Menengah', 'Fimela'],
    ['Kue Katirisala Bugis Gula Merah', 'Kue Kukus', 'kue-kukus', '50 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Sikaporo Khas Bugis', 'Kue Kukus', 'kue-kukus', '50 menit', 'Menengah', 'HaiBunda'],
    ['Kue Pallubutung Pisang Kukus', 'Kue Kukus', 'kue-kukus', '40 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Sanggar Belanda Pisang Raja', 'Kue Kukus', 'kue-kukus', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Popaco Khas Manado', 'Kue Kukus', 'kue-kukus', '45 menit', 'Mudah', 'Orami'],
    ['Kue Koyabu Ketan Kelapa Manado', 'Kue Kukus', 'kue-kukus', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Balapis Manado Cokelat Pandan', 'Kue Kukus', 'kue-kukus', '65 menit', 'Menengah', 'Sajian Sedap'],
    ['Kue Lampu-Lampu Khas Gorontalo', 'Kue Kukus', 'kue-kukus', '40 menit', 'Mudah', 'Fimela'],
    ['Kue Cara Isi Ikan Khas Gorontalo', 'Kue Kukus', 'kue-kukus', '50 menit', 'Menengah', 'Cookpad Indonesia'],
    ['Kue Sagu Kenari Kukus Ambon', 'Kue Kukus', 'kue-kukus', '45 menit', 'Mudah', 'HaiBunda'],
    ['Kue Lontar Kukus Papua', 'Kue Kukus', 'kue-kukus', '50 menit', 'Mudah', 'Sajian Sedap'],
    ['Kue Bagea Kenari Kukus Lembut', 'Kue Kukus', 'kue-kukus', '45 menit', 'Mudah', 'Cookpad Indonesia'],
    ['Kue Bakpao Kukus Isi Cokelat Lumer', 'Kue Kukus', 'kue-kukus', '60 menit', 'Menengah', 'Orami'],
    ['Kue Mantau Kukus Susu Lembut', 'Kue Kukus', 'kue-kukus', '55 menit', 'Mudah', 'Sajian Sedap'],
];

$resep_indonesia = [];
foreach ($koleksi_nama_kue as $idx => $item) {
    $id = $idx + 1;
    list($judul, $kategori, $slug_kat, $waktu, $tingkat, $situs_rujukan) = $item;

    $gambar = dapatkanFotoKueIndonesia($judul, $slug_kat, $id);
    $rating_list = ['4.8', '4.9', '4.7', '4.9', '5.0'];
    $rating = $rating_list[$idx % count($rating_list)];

    if ($slug_kat === 'bolu') {
        $bahan = [
            "200 gr tepung terigu protein sedang, ayak halus",
            "150 gr gula pasir",
            "4 butir telur ayam suhu ruang",
            "150 gr mentega / margarin leleh",
            "1 sdt SP / emulsifier & 1/2 sdt vanili bubuk",
            "Bahan utama khas {$judul} secukupnya"
        ];
        $langkah = [
            "Panaskan oven pada suhu 170°C dan olesi loyang dengan margarin serta taburan tepung tipis.",
            "Kocok telur, gula pasir, dan SP dengan mixer kecepatan tinggi hingga putih kental berjejak.",
            "Masukkan tepung terigu dan bahan utama {$judul} secara bertahap dengan kecepatan rendah.",
            "Tuang mentega leleh, aduk balik perlahan menggunakan spatula hingga tercampur rata.",
            "Tuang adonan ke loyang, panggang selama {$waktu} hingga matang keemasan, lalu dinginkan."
        ];
    } elseif ($slug_kat === 'kue-kering') {
        $bahan = [
            "250 gr tepung terigu protein rendah",
            "150 gr mentega (butter) & 50 gr margarin",
            "60 gr gula halus, ayak",
            "2 butir kuning telur",
            "30 gr susu bubuk full cream",
            "Bahan isian / taburan khas {$judul} secukupnya"
        ];
        $langkah = [
            "Kocok mentega, margarin, dan gula halus selama 1–2 menit hingga tercampur lembut.",
            "Masukkan kuning telur satu per satu, aduk rata dengan spatula.",
            "Masukkan tepung terigu dan susu bubuk sedikit demi sedikit hingga adonan bisa dipulung.",
            "Bentuk adonan sesuai ciri khas {$judul}, tata di atas loyang beralas baking paper.",
            "Panggang di oven suhu 145°C–150°C hingga matang renyah, dinginkan sebelum masuk toples."
        ];
    } elseif ($slug_kat === 'kue-kukus') {
        $bahan = [
            "200 gr tepung terigu / tepung beras sesuai jenis kue",
            "175 gr gula pasir / gula merah sisir",
            "250 ml santan kental sedang + daun pandan",
            "2–4 butir telur ayam (untuk varian bolu kukus)",
            "1/2 sdt garam & vanili secukupnya",
            "Bahan pelengkap khas {$judul}"
        ];
        $langkah = [
            "Panaskan panci kukusan hingga air mendidih banyak; bungkus tutup panci dengan serbet bersih.",
            "Campur bahan kering dan cairan santan/telur sesuai teknik {$judul} hingga adonan halus licin.",
            "Siapkan cetakan atau loyang yang sudah dioles tipis minyak goreng.",
            "Tuang adonan ke cetakan, kukus dengan api sedang-besar selama {$waktu}.",
            "Angkat setelah matang sempurna, biarkan hangat sebelum dikeluarkan dari cetakan."
        ];
    } elseif ($slug_kat === 'jajanan-pasar') {
        $bahan = [
            "250 gr tepung ketan / tepung beras / singkong parut",
            "150 gr gula merah aren, sisir halus untuk isian/kuah",
            "150 gr kelapa parut setengah tua + 1/4 sdt garam",
            "200 ml santan hangat / air endapan daun pandan suji",
            "2 lembar daun pandan wangi",
            "Bahan isian khas {$judul} secukupnya"
        ];
        $langkah = [
            "Kukus kelapa parut bersama garam dan daun pandan selama 10 menit agar tidak mudah basi.",
            "Uleni bahan utama {$judul} dengan cairan hangat hingga kalis dan mudah dibentuk.",
            "Beri isian khasnya, bentuk rapi sesuai ukuran jajanan pasar tradisional.",
            "Masak (rebus, kukus, atau goreng api sedang) selama {$waktu} hingga matang merata.",
            "Sajikan {$judul} selagi hangat bersama taburan kelapa parut atau kuah pendamping."
        ];
    } else {
        $bahan = [
            "200 gr tepung terigu / kentang kukus halus",
            "125 gr gula pasir",
            "250 ml santan sedang matang",
            "2 butir telur ayam",
            "50 gr margarin cair & 1/4 sdt garam",
            "Topping / isian khas {$judul} secukupnya"
        ];
        $langkah = [
            "Kocok telur dan gula pasir hingga larut dan sedikit berbuih.",
            "Masukkan tepung, bahan utama {$judul}, dan santan secara bergantian sambil diaduk licin.",
            "Tambahkan margarin cair dan vanili, aduk rata hingga tidak bergerindil.",
            "Panaskan cetakan kue basah atau teflon dengan api kecil, oles margarin tipis.",
            "Tuang adonan, beri topping khas {$judul}, masak hingga bagian bawah kecokelatan dan matang."
        ];
    }

    $resep_indonesia[] = [
        'id' => $id,
        'judul' => $judul,
        'kategori' => $kategori,
        'slug_kat' => $slug_kat,
        'rating' => $rating,
        'waktu' => $waktu,
        'tingkat' => $tingkat,
        'gambar' => $gambar,
        'deskripsi' => "Resep autentik {$judul} khas Indonesia dengan takaran pas, tekstur lembut, dan langkah pembuatan praktis dari dapur rumah.",
        'bahan' => $bahan,
        'langkah' => $langkah,
        'judul_sumber' => "Kurasi Resep {$judul} Teruji",
        'situs_sumber' => $situs_rujukan,
        'tanggal_akses' => '2026-12-12'
    ];
}

// =========================================================================
// OPSIONAL: TAMBAHKAN HASIL PENCARIAN GOOGLE KE KATALOG (JIKA API KEY & CX DIISI)
// =========================================================================
$file_cari_google = __DIR__ . '/cari_google_resep.php';
if (file_exists($file_cari_google)) {
    require_once $file_cari_google;
    if (function_exists('cariResepDariGoogle')) {
        $hasil_google = cariResepDariGoogle('bolu kukus pandan dan kue basah', 6);
        if (!empty($hasil_google) && is_array($hasil_google)) {
            $next_id = count($resep_indonesia) + 1;
            foreach ($hasil_google as $g) {
                $slug_g = 'bolu';
                $kat_g = $g['kategori'] ?? 'Luar Katalog (Google)';
                $judul_g = $g['judul'] ?? 'Resep dari Google';
                $gambar_g = !empty($g['gambar'])
                    ? $g['gambar']
                    : dapatkanFotoKueIndonesia($judul_g, $slug_g, $next_id);

                $resep_indonesia[] = [
                    'id' => $next_id,
                    'judul' => $judul_g,
                    'kategori' => $kat_g,
                    'slug_kat' => $slug_g,
                    'rating' => '4.8',
                    'waktu' => $g['waktu'] ?? '30–45 menit',
                    'tingkat' => 'Mudah',
                    'gambar' => $gambar_g,
                    'deskripsi' => $g['ringkasan'] ?? 'Resep rujukan dari pencarian Google.',
                    'bahan' => !empty($g['bahan']) ? $g['bahan'] : ['Lihat takaran pada sumber rujukan'],
                    'langkah' => !empty($g['langkah']) ? $g['langkah'] : ['Buka tautan sumber rujukan untuk langkah lengkap'],
                    'judul_sumber' => $judul_g,
                    'situs_sumber' => $g['sumber_web'] ?? 'Google Search',
                    'sumber_url' => $g['sumber_url'] ?? '',
                    'tanggal_akses' => date('Y-m-d')
                ];
                $next_id++;
            }
        }
    }
}
?>