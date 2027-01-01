<?php
/** Foxitiguard domain price sync using WHMCS GetTLDPricing API. */
declare(strict_types=1);
require __DIR__ . '/includes/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function fg_sync_reply(array $v, int $status=200): void { http_response_code($status); echo json_encode($v, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); exit; }
$cfg = __DIR__ . '/includes/whmcs-api-config.php';
if (!is_file($cfg)) fg_sync_reply(['ok'=>false,'error'=>'Missing includes/whmcs-api-config.php'],500);
require $cfg;
foreach (['FG_WHMCS_API_IDENTIFIER','FG_WHMCS_API_SECRET','FG_WHMCS_API_URL','FG_WHMCS_API_CURRENCY_ID'] as $c) {
    if (!defined($c)) fg_sync_reply(['ok'=>false,'error'=>'Missing API configuration constant: '.$c],500);
}
$id=(string)FG_WHMCS_API_IDENTIFIER; $secret=(string)FG_WHMCS_API_SECRET;
if ($id==='' || $secret==='' || strpos($id,'PASTE_')===0 || strpos($secret,'PASTE_')===0) fg_sync_reply(['ok'=>false,'error'=>'Add your NEW WHMCS API credentials to includes/whmcs-api-config.php'],500);
$file=__DIR__.'/includes/domain-prices.txt';
$age=is_file($file)?time()-(int)filemtime($file):PHP_INT_MAX;
$force=isset($_GET['force']) && $_GET['force']==='1';
if (!$force && $age < 6*3600) fg_sync_reply(['ok'=>true,'skipped'=>'Last successful sync is less than 6 hours old','cache_age_seconds'=>$age]);
if (!function_exists('curl_init')) fg_sync_reply(['ok'=>false,'error'=>'PHP cURL extension is unavailable'],500);
$post=['action'=>'GetTLDPricing','username'=>$id,'password'=>$secret,'currencyid'=>(string)FG_WHMCS_API_CURRENCY_ID,'responsetype'=>'json'];
$ch=curl_init((string)FG_WHMCS_API_URL);
curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>http_build_query($post),CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>60,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_HTTPHEADER=>['Accept: application/json'],CURLOPT_USERAGENT=>'Foxitiguard-DomainSync/3.0']);
$body=curl_exec($ch); $err=curl_error($ch); $http=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE); curl_close($ch);
if (!is_string($body)||$body===''||$http!==200) fg_sync_reply(['ok'=>false,'error'=>'WHMCS API request failed','http_status'=>$http,'detail'=>$err],502);
$data=json_decode($body,true);
if (!is_array($data)||($data['result']??'')!=='success'||!is_array($data['pricing']??null)) fg_sync_reply(['ok'=>false,'error'=>'WHMCS API returned an unsuccessful or invalid response','api_message'=>$data['message']??null],502);
$currency=strtoupper((string)($data['currency']['code']??''));
if ($currency!== 'USD') fg_sync_reply(['ok'=>false,'error'=>'WHMCS returned a currency other than USD; existing price file was preserved','received_currency'=>$currency,'requested_currency_id'=>(int)FG_WHMCS_API_CURRENCY_ID],409);
$catMap=['popular'=>'P','business'=>'B','technology'=>'T','services'=>'V','shopping'=>'H','education'=>'E','money and finance'=>'M','food and drink'=>'F','leisure and recreation'=>'L','real estate'=>'R','arts and entertainment'=>'A','sports'=>'S','geographic'=>'G','novelty'=>'N','other'=>'O'];
$rows=[];
foreach ($data['pricing'] as $key=>$item) {
 if (!is_array($item)) continue;
 $tld=strtolower(ltrim(trim((string)($item['tld']??$key)),'.'));
 if ($tld==='' || !preg_match('/^[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?$/',$tld)) continue;
 $reg=$item['register']['1']??null; $transfer=$item['transfer']['1']??null; $renew=$item['renew']['1']??null;
 if (!is_numeric($reg)||!is_numeric($renew)) continue;
 $fmt=static function($v):string { return rtrim(rtrim(number_format((float)$v,2,'.',''),'0'),'.'); };
 $cat='O'; foreach (($item['categories']??[]) as $c) { $k=strtolower(trim((string)$c)); if(isset($catMap[$k])){$cat=$catMap[$k];break;} }
 $rows[$tld]=[$tld,$fmt($reg),is_numeric($transfer)?$fmt($transfer):'0',$fmt($renew),$cat];
}
$oldCount=0; if(is_file($file)){foreach(file($file,FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES)?:[] as $l){if($l!==''&&$l[0]!=='#')$oldCount++;}}
$minimum=max(100,(int)floor($oldCount*0.80));
if(count($rows)<$minimum) fg_sync_reply(['ok'=>false,'error'=>'Incomplete TLD response; previous list retained','received'=>count($rows),'minimum_expected'=>$minimum],409);
$order=['com','net','org','info','biz','bd','com.bd','net.bd','org.bd','edu.bd'];
uasort($rows,static function($a,$b)use($order){$ia=array_search($a[0],$order,true);$ib=array_search($b[0],$order,true);if($ia!==false||$ib!==false)return($ia===false?999:$ia)<=>($ib===false?999:$ib);return strcmp($a[0],$b[0]);});
$out="# Foxitiguard domain prices (USD, 1 year) — WHMCS API sync ".date('Y-m-d H:i:s')."\n# format: extension register transfer renewal category\n";
foreach($rows as $r)$out.=implode(' ',$r)."\n";
$tmp=$file.'.tmp'; if(file_put_contents($tmp,$out,LOCK_EX)===false||!rename($tmp,$file)){@unlink($tmp);fg_sync_reply(['ok'=>false,'error'=>'Unable to save domain price cache; check includes directory permissions'],500);}
fg_sync_reply(['ok'=>true,'extensions'=>count($rows),'currency'=>'USD','currency_id'=>(int)FG_WHMCS_API_CURRENCY_ID,'synced_at'=>date(DATE_ATOM)]);
