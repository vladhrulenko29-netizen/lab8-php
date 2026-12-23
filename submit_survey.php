<?php
header('Content-Type: application/json; charset=UTF-8');
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['ok'=>false,'message'=>'Метод не підтримується.'],JSON_UNESCAPED_UNICODE);exit;}
$name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$q1=trim($_POST['q1']??'');$q2=trim($_POST['q2']??'');$q3=trim($_POST['q3']??'');
if($name===''||$email===''){http_response_code(400);echo json_encode(['ok'=>false,'message'=>'Заповніть ім’я та email.'],JSON_UNESCAPED_UNICODE);exit;}
$dir=__DIR__.'/survey';if(!is_dir($dir)){mkdir($dir,0777,true);}
$now=new DateTime('now',new DateTimeZone('Europe/Kyiv'));
$at=$now->format('d.m.Y H:i:s');
$fn='survey_'.$now->format('Y-m-d_H-i-s').'_'.bin2hex(random_bytes(3)).'.txt';
$rec=implode(PHP_EOL,["Дата і час: $at","Ім'я: $name","Email: $email","Питання 1: $q1","Питання 2: $q2","Питання 3: $q3"]).PHP_EOL;
if(file_put_contents($dir.'/'.$fn,$rec)===false){http_response_code(500);echo json_encode(['ok'=>false,'message'=>'Помилка збереження.'],JSON_UNESCAPED_UNICODE);exit;}
echo json_encode(['ok'=>true,'saved_at'=>$at,'file'=>$fn,'message'=>"Анкету збережено без перезавантаження сторінки: $at"],JSON_UNESCAPED_UNICODE);