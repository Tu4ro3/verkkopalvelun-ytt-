<?php
require __DIR__.'/common.php';
header('Cache-Control: no-store');
$notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'login') {
        if (time() < ($_SESSION['gallery_wait'] ?? 0)) {
            $notice = 'Odota hetki ennen uutta yritystä.';
        } else {
            $hashFile = private_dir().'gallery-password.txt';
            $hash = is_file($hashFile) ? trim(file_get_contents($hashFile)) : '';
            $password = $_POST['password'] ?? '';
            if ($hash && is_string($password) && password_verify($password, $hash)) {
                session_regenerate_id(true);
                $_SESSION['gallery_login'] = true;
                $_SESSION['csrf'] = bin2hex(random_bytes(32));
                header('Location: gallery_edit.php'); exit;
            }
            $_SESSION['gallery_wait'] = time()+3;
            $notice = 'Kirjautuminen epäonnistui.';
        }
    } elseif (!empty($_SESSION['gallery_login'])) {
        if ($action === 'logout') {
            unset($_SESSION['gallery_login']); session_regenerate_id(true);
            header('Location: gallery_edit.php'); exit;
        }
        if ($action === 'replace') {
            $slot = $_POST['slot'] ?? '';
            $tmp = null;
            try {
                if (!in_array($slot, ['1','2','3'], true)) throw new RuntimeException();
                $f = $_FILES['photo'] ?? [];
                if (($f['error'] ?? -1) !== UPLOAD_ERR_OK || $f['size'] > 5*1024*1024 || !is_uploaded_file($f['tmp_name'])) throw new RuntimeException();
                $info = @getimagesize($f['tmp_name']);
                if (!$info || $info[2] !== IMAGETYPE_JPEG || $info[0]*$info[1] > 40000000 || (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']) !== 'image/jpeg') throw new RuntimeException();
                if (!function_exists('imagecreatefromjpeg')) throw new RuntimeException();
                $im = @imagecreatefromjpeg($f['tmp_name']);
                if (!$im) throw new RuntimeException();
                $tmp = tempnam(__DIR__.'/images', 'gallery-');
                if (!$tmp || !imagejpeg($im, $tmp, 90)) throw new RuntimeException();
                imagedestroy($im);
                if (!rename($tmp, __DIR__.'/images/project'.$slot.'.jpg')) throw new RuntimeException();
                $notice = 'Kuva vaihdettu onnistuneesti.';
            } catch (Throwable $ex) { $notice = 'Kuvan vaihto epäonnistui. Valitse JPG-kuva (enintään 5 Mt). Tarkista GD-laajennus.'; }
            finally { if ($tmp && is_file($tmp)) unlink($tmp); }
        }
    }
}
?>
<!doctype html><html lang="fi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Gallerian muokkaus</title><link rel="stylesheet" href="style.css"><style>main.editor{max-width:1000px;margin:40px auto;padding:24px}.editor form{display:grid;gap:12px;margin:16px 0}.editor input{max-width:100%}.editor-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:20px}.editor-grid article{background:white;padding:16px}.editor-grid img{width:100%;height:180px;object-fit:contain}</style></head><body><main class="editor"><a href="index.php">← Takaisin sivustolle</a><h1>Gallerian muokkaus</h1><?php if ($notice): ?><p role="status"><?=e($notice)?></p><?php endif; ?>
<?php if (empty($_SESSION['gallery_login'])): ?><form method="post"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><input type="hidden" name="action" value="login"><label for="password">Salasana</label><input id="password" name="password" type="password" required><button class="button">Kirjaudu</button></form>
<?php else: ?><p>Valitse korvaava JPG-kuva (enintään 5 Mt).</p><div class="editor-grid"><?php for($i=1;$i<=3;$i++): ?><article><h2>Kuva <?=$i?></h2><img src="images/project<?=$i?>.jpg?v=<?=hash_file('sha256',__DIR__.'/images/project'.$i.'.jpg')?>" alt="Remonttikohde <?=$i?>"><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><input type="hidden" name="action" value="replace"><input type="hidden" name="slot" value="<?=$i?>"><input type="file" name="photo" accept="image/jpeg" required aria-label="Uusi kuva <?=$i?>"><button class="button">Vaihda kuva</button></form></article><?php endfor; ?></div><form method="post"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><input type="hidden" name="action" value="logout"><button class="button">Kirjaudu ulos</button></form><?php endif; ?></main></body></html>
