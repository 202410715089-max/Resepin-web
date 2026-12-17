-- =====================================================
-- DATABASE RESEPIN  (import lewat phpMyAdmin)
-- MySQL/MariaDB | utf8mb4
-- Login demo: rian@email.com / rian123
-- =====================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS ai_chat, riwayat_pencarian, riwayat_dilihat, favorit, sumber_data, tips, langkah, bahan, resep, kategori, panduan, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE resep (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NOT NULL,
  nama VARCHAR(120) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE,
  deskripsi TEXT NOT NULL,
  waktu_menit INT NOT NULL,
  porsi INT NOT NULL,
  tingkat ENUM('Mudah','Sedang','Sulit') DEFAULT 'Sedang',
  tanpa_oven TINYINT(1) DEFAULT 0,
  rating DECIMAL(2,1) DEFAULT 0.0,
  jumlah_ulasan INT DEFAULT 0,
  kata_kunci TEXT NOT NULL COMMENT 'dipakai AI Agent untuk mencocokkan pertanyaan',
  emoji VARCHAR(20) DEFAULT NULL,
  warna VARCHAR(20) DEFAULT NULL,
  gambar VARCHAR(150) DEFAULT NULL,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bahan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  resep_id INT NOT NULL,
  urutan INT NOT NULL,
  nama_bahan VARCHAR(200) NOT NULL,
  FOREIGN KEY (resep_id) REFERENCES resep(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE langkah (
  id INT AUTO_INCREMENT PRIMARY KEY,
  resep_id INT NOT NULL,
  urutan INT NOT NULL,
  deskripsi TEXT NOT NULL,
  FOREIGN KEY (resep_id) REFERENCES resep(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tips (
  id INT AUTO_INCREMENT PRIMARY KEY,
  resep_id INT NOT NULL,
  urutan INT NOT NULL,
  isi VARCHAR(255) NOT NULL,
  FOREIGN KEY (resep_id) REFERENCES resep(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dataset: rujukan sumber (Google) tiap resep
CREATE TABLE sumber_data (
  id INT AUTO_INCREMENT PRIMARY KEY,
  resep_id INT NOT NULL,
  judul VARCHAR(200) NOT NULL,
  situs VARCHAR(80) NOT NULL,
  url VARCHAR(300) NOT NULL,
  tanggal_akses DATE NOT NULL,
  FOREIGN KEY (resep_id) REFERENCES resep(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE favorit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  resep_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_fav (user_id, resep_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (resep_id) REFERENCES resep(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE riwayat_dilihat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  resep_id INT NOT NULL,
  dilihat_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (resep_id) REFERENCES resep(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE riwayat_pencarian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  kata VARCHAR(150) NOT NULL,
  waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ai_chat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  pesan TEXT NOT NULL,
  balasan TEXT NOT NULL,
  resep_ids VARCHAR(100) DEFAULT NULL,
  waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE panduan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  urutan INT NOT NULL,
  judul VARCHAR(120) NOT NULL,
  isi TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------- DATA AWAL ----------------
INSERT INTO users (nama, email, password) VALUES
('Rian Rahmansyah','rian@email.com','$2b$10$QgbXijmkPDUtWNfeK5Z.n.zLIR8OHbJe5JamCS6UIk6b/V4jMMIF2');

INSERT INTO kategori (nama) VALUES ('Cheesecake'),('Cake Cokelat'),('Cake Buah & Warna'),('Dessert');

INSERT INTO panduan (urutan, judul, isi) VALUES
(1,'Siapkan bahan dalam suhu yang tepat','Telur, butter, dan cream cheese sebaiknya bersuhu ruang agar adonan tercampur rata dan tidak bergerindil.'),
(2,'Timbang, jangan kira-kira','Kue sangat sensitif terhadap takaran. Gunakan timbangan dapur dan sendok takar standar.'),
(3,'Kenali oven kamu','Suhu oven tiap merek bisa berbeda. Gunakan termometer oven dan jangan membuka pintu oven di 2/3 awal pemanggangan.'),
(4,'Dinginkan sebelum menghias','Kue yang masih hangat akan melelehkan krim. Tunggu benar-benar dingin sebelum diberi whipping cream atau ganache.'),
(5,'Pilih resep tanpa oven jika belum punya oven','Cheesecake dan tiramisu bisa dibuat tanpa dipanggang, cukup disimpan di kulkas beberapa jam.');

INSERT INTO resep (kategori_id,nama,slug,deskripsi,waktu_menit,porsi,tingkat,tanpa_oven,rating,jumlah_ulasan,kata_kunci,emoji,warna) VALUES
(1,'Cheesecake Oreo Lembut & Creamy','cheesecake-oreo','Cheesecake Oreo dengan tekstur lembut dan rasa cokelat yang menggoda. Tidak perlu oven, cocok untuk ide jualan maupun hidangan spesial di rumah.',60,8,'Mudah',1,4.9,1200,'oreo cheesecake cokelat creamy lembut tanpa oven no bake keju dessert jualan pemula mudah biskuit','🍪','#d9c7b8'),
(2,'Black Forest Cake','black-forest-cake','Kue cokelat berlapis whipped cream dan ceri dengan taburan cokelat serut. Favorit untuk kue ulang tahun.',90,10,'Sedang',0,4.8,980,'black forest cokelat ceri cherry ulang tahun cake panggang bolu whipped cream serut coklat','🍒','#8a4b3a'),
(3,'Red Velvet Cake','red-velvet-cake','Cake merah lembut dengan frosting cream cheese. Dibuat dengan teknik kukus sehingga teksturnya empuk dan lembut.',70,8,'Sedang',1,4.8,860,'red velvet merah kukus lembut empuk bolu cream cheese frosting keju tanpa oven cake bolu kukus','❤️','#c8404f'),
(3,'Rainbow Cake','rainbow-cake','Cake berlapis enam warna pelangi, ceria dan cocok untuk pesta ulang tahun anak.',90,10,'Sulit',0,4.7,640,'rainbow pelangi warna warni ulang tahun anak pesta cake berlapis butter cream vanila','🌈','#f2b6c8'),
(1,'Japanese Cotton Cake','japanese-cotton-cake','Cheesecake ala Jepang yang super lembut dan bergoyang seperti kapas, dipanggang dengan teknik water bath.',75,8,'Sulit',0,4.7,710,'japanese cotton cheesecake kapas lembut empuk jiggly cream cheese oven water bath kukus keju','☁️','#f1e3a8'),
(2,'Brownies Cokelat','brownies-cokelat','Brownies cokelat padat dengan permukaan renyah dan bagian dalam fudgy. Bahan sederhana dan cepat dibuat.',50,12,'Mudah',0,4.8,1500,'brownies brownie cokelat coklat fudgy padat cepat mudah pemula camilan jualan panggang','🍫','#6b3f2e'),
(4,'Tiramisu Cake','tiramisu-cake','Dessert Italia berlapis biskuit lady finger, krim mascarpone, kopi, dan cokelat bubuk. Tanpa oven.',45,8,'Mudah',1,4.8,930,'tiramisu kopi coffee mascarpone italia dessert tanpa oven no bake lady finger cokelat bubuk dingin','☕','#b08968');

-- ===== Cheesecake Oreo =====
SET @r = (SELECT id FROM resep WHERE slug='cheesecake-oreo');
INSERT INTO bahan (resep_id,urutan,nama_bahan) VALUES
(@r,1,'200 gr biskuit Oreo (pisahkan krimnya)'),(@r,2,'100 gr mentega cair'),(@r,3,'400 gr cream cheese'),
(@r,4,'100 gr gula pasir'),(@r,5,'200 ml whipping cream cair'),(@r,6,'1 sdt ekstrak vanila');
INSERT INTO langkah (resep_id,urutan,deskripsi) VALUES
(@r,1,'Hancurkan biskuit Oreo hingga halus, campur dengan mentega cair, lalu tekan ke dasar loyang 18 cm. Dinginkan 15 menit.'),
(@r,2,'Kocok cream cheese dengan gula pasir dan vanila hingga halus dan tanpa gumpalan.'),
(@r,3,'Kocok whipping cream dingin hingga kaku, lalu lipat perlahan ke adonan cream cheese.'),
(@r,4,'Masukkan sebagian remahan Oreo ke adonan, tuang ke atas dasar biskuit, ratakan, lalu taburi sisa Oreo.'),
(@r,5,'Simpan di kulkas minimal 4 jam (lebih baik semalaman) sebelum dipotong.');
INSERT INTO tips (resep_id,urutan,isi) VALUES
(@r,1,'Gunakan bahan berkualitas, cream cheese suhu ruang agar halus.'),(@r,2,'Simpan di kulkas minimal 4 jam.'),(@r,3,'Hias sesuai selera.');
INSERT INTO sumber_data (resep_id,judul,situs,url,tanggal_akses) VALUES
(@r,'Resep Oreo Cheesecake (No Baked)','Orami','https://www.orami.co.id/tools/resep/resep-oreo-cheesecake-no-baked','2026-12-12'),
(@r,'No-Bake Oreo Cheesecake','Live Well Bake Often','https://livewellbakeoften.com/no-bake-oreo-cheesecake','2026-12-12'),
(@r,'Cheesecake with Oreo Crust (no bake)','Cookpad','https://cookpad.com/us/recipes/243736','2026-12-12');

-- ===== Black Forest =====
SET @r = (SELECT id FROM resep WHERE slug='black-forest-cake');
INSERT INTO bahan (resep_id,urutan,nama_bahan) VALUES
(@r,1,'4 butir telur'),(@r,2,'100 gr gula pasir'),(@r,3,'100 gr tepung terigu protein sedang'),(@r,4,'25 gr cokelat bubuk'),
(@r,5,'75 gr butter, lelehkan'),(@r,6,'1 kaleng buah ceri (sirupnya disisihkan)'),(@r,7,'300 ml whipping cream'),(@r,8,'Cokelat batang untuk diserut');
INSERT INTO langkah (resep_id,urutan,deskripsi) VALUES
(@r,1,'Kocok telur dan gula hingga mengembang dan jejak pengocok terlihat.'),
(@r,2,'Ayak tepung dan cokelat bubuk, masukkan bertahap sambil diaduk lipat, lalu tuang butter cair.'),
(@r,3,'Panggang di loyang 20 cm suhu 170°C selama 35-40 menit. Dinginkan lalu iris menjadi 3 lapis.'),
(@r,4,'Olesi tiap lapis dengan sirup ceri, krim kocok, dan potongan ceri.'),
(@r,5,'Tutup seluruh permukaan dengan krim, hias dengan cokelat serut dan ceri. Dinginkan sebelum disajikan.');
INSERT INTO tips (resep_id,urutan,isi) VALUES
(@r,1,'Kue harus benar-benar dingin sebelum dilapisi krim.'),(@r,2,'Gunakan whipping cream dingin agar cepat kaku.');
INSERT INTO sumber_data (resep_id,judul,situs,url,tanggal_akses) VALUES
(@r,'5 Resep Black Forest (Orami)','Orami','https://www.orami.co.id/magazine/resep-black-forest','2026-12-12'),
(@r,'5 Resep Black Forest yang Lumer','HaiBunda','https://www.haibunda.com/moms-life/20230530105126-90-306259/5-resep-black-forest-yang-lumer-cocok-untuk-dessert','2026-12-12'),
(@r,'Black Forest Cake Recipe','MasterClass','https://www.masterclass.com/articles/black-forest-cake','2026-12-12');

-- ===== Red Velvet =====
SET @r = (SELECT id FROM resep WHERE slug='red-velvet-cake');
INSERT INTO bahan (resep_id,urutan,nama_bahan) VALUES
(@r,1,'4 butir telur ayam'),(@r,2,'200 gr gula pasir'),(@r,3,'1 sdm SP / emulsifier'),(@r,4,'200 gr tepung terigu'),
(@r,5,'1 sdm cokelat bubuk'),(@r,6,'Pewarna merah secukupnya'),(@r,7,'100 ml minyak sayur'),(@r,8,'200 gr cream cheese + 100 gr butter + 100 gr gula halus (frosting)');
INSERT INTO langkah (resep_id,urutan,deskripsi) VALUES
(@r,1,'Kocok telur, gula, dan SP hingga putih mengembang dan kental.'),
(@r,2,'Masukkan tepung, cokelat bubuk, dan pewarna secara bertahap sambil diaduk lipat.'),
(@r,3,'Tuang minyak, aduk rata, lalu tuang ke loyang beralas kertas roti.'),
(@r,4,'Kukus dengan api sedang selama 30-35 menit. Dinginkan.'),
(@r,5,'Oles dengan frosting cream cheese dan hias dengan remahan cake atau parutan keju.');
INSERT INTO tips (resep_id,urutan,isi) VALUES
(@r,1,'Bungkus tutup kukusan dengan kain agar air tidak menetes.'),(@r,2,'Gunakan pewarna gel agar warna lebih pekat.');
INSERT INTO sumber_data (resep_id,judul,situs,url,tanggal_akses) VALUES
(@r,'5 Resep Red Velvet Cake','Orami','https://www.orami.co.id/magazine/resep-red-velvet-cake','2026-12-12'),
(@r,'Resep Cake Red Velvet Kukus','Fimela','https://www.fimela.com/lifestyle/read/4228010/resep-cake-red-velvet-kukus','2026-12-12');

-- ===== Rainbow Cake =====
SET @r = (SELECT id FROM resep WHERE slug='rainbow-cake');
INSERT INTO bahan (resep_id,urutan,nama_bahan) VALUES
(@r,1,'5 butir telur'),(@r,2,'150 gr gula pasir'),(@r,3,'150 gr tepung terigu'),(@r,4,'1 sdt vanila'),
(@r,5,'100 gr butter cair'),(@r,6,'Pewarna makanan 6 warna'),(@r,7,'300 gr butter cream');
INSERT INTO langkah (resep_id,urutan,deskripsi) VALUES
(@r,1,'Kocok telur dan gula hingga mengembang, masukkan tepung dan vanila, lalu tuang butter cair.'),
(@r,2,'Bagi adonan menjadi 6 bagian sama banyak dan beri pewarna berbeda pada tiap bagian.'),
(@r,3,'Panggang tiap warna di loyang 18 cm suhu 170°C selama 15-18 menit.'),
(@r,4,'Setelah dingin, susun lapisan dengan butter cream di antaranya.'),
(@r,5,'Selimuti seluruh kue dengan butter cream dan hias sesuai selera.');
INSERT INTO tips (resep_id,urutan,isi) VALUES (@r,1,'Gunakan pewarna gel agar warna tetap cerah setelah dipanggang.');
INSERT INTO sumber_data (resep_id,judul,situs,url,tanggal_akses) VALUES
(@r,'Pencarian resep Rainbow Cake','Cookpad','https://cookpad.com/id/cari/rainbow%20cake','2026-12-12');

-- ===== Japanese Cotton Cake =====
SET @r = (SELECT id FROM resep WHERE slug='japanese-cotton-cake');
INSERT INTO bahan (resep_id,urutan,nama_bahan) VALUES
(@r,1,'250 gr cream cheese'),(@r,2,'50 gr butter'),(@r,3,'100 ml susu cair'),(@r,4,'6 butir telur (pisahkan kuning dan putih)'),
(@r,5,'80 gr gula pasir'),(@r,6,'40 gr tepung terigu'),(@r,7,'20 gr maizena');
INSERT INTO langkah (resep_id,urutan,deskripsi) VALUES
(@r,1,'Lelehkan cream cheese, butter, dan susu di atas panci berisi air hangat (double boiler) hingga halus.'),
(@r,2,'Masukkan kuning telur, lalu tepung dan maizena yang telah diayak.'),
(@r,3,'Kocok putih telur dan gula hingga soft peak, lipat bertahap ke adonan.'),
(@r,4,'Tuang ke loyang beralas kertas, panggang secara water bath 150°C selama 60 menit.'),
(@r,5,'Biarkan dingin di dalam oven dengan pintu sedikit terbuka sebelum dikeluarkan.');
INSERT INTO tips (resep_id,urutan,isi) VALUES (@r,1,'Jangan kocok putih telur hingga kering agar tidak retak.'),(@r,2,'Bungkus loyang dengan alumunium foil saat water bath.');
INSERT INTO sumber_data (resep_id,judul,situs,url,tanggal_akses) VALUES
(@r,'Pencarian resep Japanese Cotton Cheesecake','Cookpad','https://cookpad.com/id/cari/japanese%20cotton%20cheesecake','2026-12-12');

-- ===== Brownies =====
SET @r = (SELECT id FROM resep WHERE slug='brownies-cokelat');
INSERT INTO bahan (resep_id,urutan,nama_bahan) VALUES
(@r,1,'150 gr dark cooking chocolate'),(@r,2,'100 gr butter'),(@r,3,'3 butir telur'),(@r,4,'120 gr gula pasir'),
(@r,5,'80 gr tepung terigu'),(@r,6,'20 gr cokelat bubuk'),(@r,7,'Kacang almond / choco chips (opsional)');
INSERT INTO langkah (resep_id,urutan,deskripsi) VALUES
(@r,1,'Lelehkan cokelat dan butter, aduk rata lalu dinginkan sebentar.'),
(@r,2,'Kocok telur dan gula sebentar saja hingga larut, tidak perlu mengembang.'),
(@r,3,'Campurkan lelehan cokelat, lalu masukkan tepung dan cokelat bubuk yang diayak.'),
(@r,4,'Tuang ke loyang 20x20 cm beralas kertas, panggang 170°C selama 25-30 menit.'),
(@r,5,'Dinginkan sebelum dipotong agar tekstur fudgy terbentuk.');
INSERT INTO tips (resep_id,urutan,isi) VALUES (@r,1,'Jangan terlalu matang, tusuk lidi harus masih sedikit basah.');
INSERT INTO sumber_data (resep_id,judul,situs,url,tanggal_akses) VALUES
(@r,'Pencarian resep Brownies','Cookpad','https://cookpad.com/id/cari/brownies','2026-12-12');

-- ===== Tiramisu =====
SET @r = (SELECT id FROM resep WHERE slug='tiramisu-cake');
INSERT INTO bahan (resep_id,urutan,nama_bahan) VALUES
(@r,1,'200 gr biskuit lady finger'),(@r,2,'250 gr mascarpone / cream cheese'),(@r,3,'200 ml whipping cream'),(@r,4,'60 gr gula halus'),
(@r,5,'200 ml kopi espresso dingin'),(@r,6,'Cokelat bubuk untuk taburan');
INSERT INTO langkah (resep_id,urutan,deskripsi) VALUES
(@r,1,'Kocok mascarpone dengan gula halus hingga lembut.'),
(@r,2,'Kocok whipping cream hingga kaku, lipat ke campuran mascarpone.'),
(@r,3,'Celupkan lady finger sebentar ke kopi, susun di dasar wadah.'),
(@r,4,'Tuang separuh krim, ulangi lapisan biskuit dan krim.'),
(@r,5,'Dinginkan minimal 6 jam, taburi cokelat bubuk sebelum disajikan.');
INSERT INTO tips (resep_id,urutan,isi) VALUES (@r,1,'Celup biskuit hanya 1-2 detik agar tidak hancur.');
INSERT INTO sumber_data (resep_id,judul,situs,url,tanggal_akses) VALUES
(@r,'Pencarian resep Tiramisu','Cookpad','https://cookpad.com/id/cari/tiramisu','2026-12-12');

-- Contoh favorit & riwayat untuk user demo
INSERT INTO favorit (user_id,resep_id) SELECT 1,id FROM resep WHERE slug IN ('cheesecake-oreo','brownies-cokelat','tiramisu-cake');
INSERT INTO riwayat_dilihat (user_id,resep_id) SELECT 1,id FROM resep WHERE slug='cheesecake-oreo';