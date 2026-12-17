<?php
require 'common.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') {http_response_code(405);exit;}
csrf();
$files=[];
try {
 $values=[]; foreach(['name','email','phone','message'] as $key) {$v=$_POST[$key]??''; if(!is_string($v)) throw new RuntimeException(); $values[]=trim($v);}
 [$name,$email,$phone,$message]=$values;
 if (!$name || !$message || !filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($name)>100||strlen($email)>255||mb_strlen($phone)>30||mb_strlen($message)>10000) throw new RuntimeException();
 if (time()-($_SESSION['last_request']??0)<15 || !empty($_POST['website'])) throw new RuntimeException();
 $pdo->beginTransaction();
 $pdo->prepare('INSERT INTO requests(name,email,phone,message) VALUES(?,?,?,?)')->execute($values);
 $id=$pdo->lastInsertId(); $photos=$_FILES['photos']??null;
 if ($photos) {if(count($photos['name'])>5) throw new RuntimeException(); foreach($photos['name'] as $i=>$n) {if($photos['error'][$i]===UPLOAD_ERR_NO_FILE) continue; $f=[];foreach(['name','tmp_name','size','error'] as $k)$f[$k]=$photos[$k][$i]; $filename=save_image($f,private_dir());$files[]=$filename;$pdo->prepare('INSERT INTO request_images(request_id,filename) VALUES(?,?)')->execute([$id,$filename]);}}
 $pdo->commit(); $_SESSION['last_request']=time(); $_SESSION['notice']='success';
} catch(Throwable $ex) {if($pdo->inTransaction())$pdo->rollBack();foreach($files as $f)@unlink(private_dir().$f);error_log($ex->getMessage());$_SESSION['notice']='error';}
header('Location: index.php#yhteystiedot',true,303);exit;
