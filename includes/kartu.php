<?php // $r = baris resep
$fav = is_fav($pdo,$r['id']); ?>
<div class="kartu"><a href="resep.php?slug=<?= e($r['slug']) ?>"><?= thumb($r) ?></a>
<div class="kartu-b"><div><a href="resep.php?slug=<?= e($r['slug']) ?>"><b><?= e($r['nama']) ?></b></a>
<div class="rate">⭐ <?= e($r['rating']) ?></div></div>
<button class="heart <?= $fav?'on':'' ?>" data-id="<?= $r['id'] ?>" title="Simpan favorit">♥</button></div></div>
