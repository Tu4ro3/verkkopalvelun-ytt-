<?php
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
require_once __DIR__.'/db.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function e($v): string {return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function csrf(): void {if (!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['csrf'],$_POST['csrf'])) {http_response_code(403);exit('Virheellinen pyyntö.');}}
function private_dir(): string {return dirname(__DIR__,2).'/jorma_private/';}
function save_image(array $f,string $dir): string {
 if (($f['error']??-1)!==UPLOAD_ERR_OK || $f['size']>5*1024*1024 || !is_uploaded_file($f['tmp_name'])) throw new RuntimeException('Virheellinen tiedosto.');
 $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
 if (!isset($types[$mime]) || !@getimagesize($f['tmp_name'])) throw new RuntimeException('Virheellinen kuva.');
 if (!is_dir($dir) && !mkdir($dir,0700,true)) throw new RuntimeException('Tallennusvirhe.');
 $name=bin2hex(random_bytes(16)).'.'.$types[$mime];
 if (!move_uploaded_file($f['tmp_name'],$dir.$name)) throw new RuntimeException('Tallennusvirhe.');
 return $name;
}
