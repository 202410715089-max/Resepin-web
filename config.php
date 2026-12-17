<?php
// Konfigurasi koneksi (sesuaikan dengan XAMPP / phpMyAdmin kamu)
session_start();
$DB_HOST='sql112.infinityfree.com'; $DB_NAME='if0_43704992_resepin'; $DB_USER='if0_43704992'; $DB_PASS='rianshinta1234';
try {
  $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",$DB_USER,$DB_PASS,[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
} catch(PDOException $e){ die('Koneksi database gagal: '.htmlspecialchars($e->getMessage())); }

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES,'UTF-8'); }
function user(){ return $_SESSION['user'] ?? null; }
function wajib_login(){ if(!user()){ header('Location: login.php'); exit; } }
function gambar($r){
  if(!empty($r['gambar']) && file_exists(__DIR__.'/'.$r['gambar'])) return $r['gambar'];
  $f='assets/img/'.$r['slug'].'.jpg'; return file_exists(__DIR__.'/'.$f)?$f:null;
}
function thumb($r,$class='thumb'){
  $g=gambar($r);
  if($g) return '<div class="'.$class.'"><img src="'.e($g).'" alt="'.e($r['nama']).'"></div>';
  return '<div class="'.$class.' ph" style="background:linear-gradient(135deg,'.e($r['warna']).',#fff3f7)"><span>'.e($r['emoji']).'</span></div>';
}
function is_fav($pdo,$rid){ if(!user())return false;
  $s=$pdo->prepare('SELECT 1 FROM favorit WHERE user_id=? AND resep_id=?'); $s->execute([user()['id'],$rid]); return (bool)$s->fetch(); }
