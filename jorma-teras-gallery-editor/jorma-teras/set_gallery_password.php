<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
echo 'Gallery password (12–72 bytes, visible while typing): ';
$password = rtrim(fgets(STDIN), "\r\n");
if (strlen($password)<12 || strlen($password)>72) exit("Invalid password length.\n");
$dir = dirname(__DIR__,2).'/jorma_private/';
if (!is_dir($dir) && !mkdir($dir,0700,true)) exit("Cannot create private folder.\n");
if (file_put_contents($dir.'gallery-password.txt',password_hash($password,PASSWORD_DEFAULT),LOCK_EX)===false) exit("Cannot save password.\n");
echo "Gallery password saved.\n";
