<?php
/** Customer contact submission for Foxitiguard Support Chat. */
declare(strict_types=1);
header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, max-age=0');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok'=>false,'error'=>'method_not_allowed']); exit; }
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($origin !== '') { $originHost = (string)parse_url($origin, PHP_URL_HOST); if ($originHost === '' || !hash_equals(strtolower($host), strtolower($originHost))) { http_response_code(403); echo json_encode(['ok'=>false,'error'=>'origin_denied']); exit; } }
$data = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($data)) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'invalid_payload']); exit; }
$name=trim((string)($data['name']??'')); $email=trim((string)($data['email']??'')); $phone=trim((string)($data['phone']??'')); $lang=($data['lang']??'bn')==='en'?'English':'বাংলা'; $marketing=!empty($data['marketing']); $token=preg_replace('/[^a-zA-Z0-9_-]/','',(string)($data['token']??''));
if (strlen($name)<2 || strlen($name)>100 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>190 || strlen($phone)<7 || strlen($phone)>25 || strlen(preg_replace('/\D/','',$phone))<7 || $token==='') { http_response_code(422); echo json_encode(['ok'=>false,'error'=>'validation_failed']); exit; }
$store=__DIR__.'/leads'; if(!is_dir($store) && !mkdir($store,0750,true)){http_response_code(500);echo json_encode(['ok'=>false,'error'=>'storage_unavailable']);exit;}
if(!is_file($store.'/.htaccess')) file_put_contents($store.'/.htaccess',"Require all denied\n");
$lock=fopen($store.'/submissions.lock','c'); if(!$lock){http_response_code(500);echo json_encode(['ok'=>false,'error'=>'storage_unavailable']);exit;} flock($lock,LOCK_EX);
$log=$store.'/submissions.jsonl'; $seen=false;
if(is_file($log)){ $fh=fopen($log,'r'); if($fh){while(($line=fgets($fh))!==false){$row=json_decode($line,true);if(is_array($row)&&hash_equals((string)($row['token']??''),$token)){$seen=true;break;}}fclose($fh);} }
if($seen){flock($lock,LOCK_UN);fclose($lock);echo json_encode(['ok'=>true,'duplicate'=>true]);exit;}
$to='support@foxitiguard.com'; $subject='New Customer Chat Registration';
$body="New customer information submitted through Foxitiguard Support Chat\n\nName: {$name}\nEmail: {$email}\nMobile: {$phone}\nPreferred Language: {$lang}\nMarketing Consent: ".($marketing?'Yes':'No')."\nSubmitted At: ".date('c')."\nSession Token: {$token}\n";
$fromDomain=preg_replace('/^www\./i','',strtolower($host)); if(!preg_match('/^[a-z0-9.-]+$/',$fromDomain))$fromDomain='foxitiguard.com';
$headers="MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nFrom: Foxitiguard Website <no-reply@{$fromDomain}>\r\nReply-To: {$email}\r\n";
$sent=@mail($to,'=?UTF-8?B?'.base64_encode($subject).'?=',$body,$headers);
if($sent){$row=['token'=>$token,'name'=>$name,'email'=>$email,'phone'=>$phone,'lang'=>$lang,'marketing'=>$marketing,'created_at'=>date('c')];file_put_contents($log,json_encode($row,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)."\n",FILE_APPEND|LOCK_EX);flock($lock,LOCK_UN);fclose($lock);echo json_encode(['ok'=>true]);exit;}
flock($lock,LOCK_UN);fclose($lock);http_response_code(503);echo json_encode(['ok'=>false,'error'=>'email_delivery_failed']);
