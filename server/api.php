<?php
ini_set('display_errors','0');
header('Cache-Control: no-store');
function fail($message,$status=400){http_response_code($status);exit($message);}
if($_SERVER['REQUEST_METHOD']!=='POST'||($_SERVER['CONTENT_TYPE']??'')!=='application/json')fail('Invalid request');
session_start(['cookie_secure'=>true,'cookie_httponly'=>true,'cookie_samesite'=>'Strict']);
[$host,$db,$user,$pass,$secret]=require __DIR__.'/config.php';
if(strlen($secret)<14||$secret==='CHANGE_SHOP_PASSWORD')fail('Set a unique shop password of 14+ characters in config.php');
$d=json_decode(file_get_contents('php://input'),true);
if(isset($d['password'])){
 if(!is_string($d['password'])||!hash_equals($secret,$d['password'])){sleep(1);fail('Incorrect password',403);}
 session_regenerate_id(true);
 $_SESSION['token']=bin2hex(random_bytes(24));
}elseif(!isset($_SESSION['token'])||$_SESSION['token']!==($d['token']??null))fail('Sign in again',403);
if(isset($d['logout'])){session_destroy();exit('{}');}
try{
 $pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $pdo->exec('CREATE TABLE IF NOT EXISTS mana_counter(id INT PRIMARY KEY,rev INT NOT NULL,body LONGTEXT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
 if(isset($d['seed']))$pdo->prepare('INSERT IGNORE INTO mana_counter VALUES(1,0,?)')->execute([json_encode(['products'=>$d['seed'],'sales'=>[]],JSON_THROW_ON_ERROR)]);
 if(isset($d['state'])){
  $s=$d['state'];
  if(!is_array($s['products']??null)||!is_array($s['sales']??null))fail('Invalid data');
  $q=$pdo->prepare('UPDATE mana_counter SET body=?,rev=rev+1 WHERE id=1 AND rev=?');
  $q->execute([json_encode(['products'=>$s['products'],'sales'=>$s['sales']],JSON_THROW_ON_ERROR),$d['rev']]);
  if(!$q->rowCount())fail('Stock changed on another device. Refresh and review.',409);
 }
 $row=$pdo->query('SELECT * FROM mana_counter WHERE id=1')->fetch();
 header('Content-Type: application/json');
 echo json_encode(['token'=>$_SESSION['token'],'rev'=>(int)$row['rev']]+json_decode($row['body'],true));
}catch(Throwable $e){fail('Database error. Check config.php, database permissions and PDO MySQL.',500);}
