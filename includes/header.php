<?php require_once __DIR__.'/../config.php'; $hal=$hal??''; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($judul??'Resepin') ?> - Resepin</title>
<link rel="stylesheet" href="assets/css/style.css"></head><body>
<nav class="nav"><a class="logo" href="index.php">🧁 <b>Resepin</b></a>
<div class="menu">
<a href="index.php" class="<?= $hal=='beranda'?'on':'' ?>">Beranda</a>
<a href="resep.php" class="<?= $hal=='resep'?'on':'' ?>">Resep</a>
<a href="panduan.php" class="<?= $hal=='panduan'?'on':'' ?>">Panduan</a>
<a href="ai-agent.php" class="<?= $hal=='ai'?'on':'' ?>">AI Agent</a>
<a href="tentang.php" class="<?= $hal=='tentang'?'on':'' ?>">Tentang</a></div>
<div class="right"><form action="resep.php" class="mini"><input name="q" placeholder="Cari resep..."><button>🔍</button></form>
<?php if(user()): ?><a class="avatar" href="dashboard.php" title="<?= e(user()['nama']) ?>"><?= e(strtoupper(substr(user()['nama'],0,1))) ?></a>
<?php else: ?><a class="btn pink" href="login.php">Masuk</a><?php endif; ?></div></nav>
<main class="wrap">
