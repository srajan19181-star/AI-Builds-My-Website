<?php
namespace App\Services;
use RuntimeException;
class SafeFetch {
 public static function publicIp(string $ip): bool {return filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_IPV4|FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE)!==false && !preg_match('/^(0\.|100\.(6[4-9]|[7-9][0-9]|1[01][0-9]|12[0-7])\.|192\.0\.0\.|198\.(18|19)\.|22[4-9]\.|23[0-9]\.|24[0-9]\.|25[0-5]\.)/',$ip);}
 public function read(string $url): string {
  $u=parse_url($url);$host=strtolower($u['host']??'');$scheme=$u['scheme']??'';$port=$u['port']??($scheme==='https'?443:80);
  if(!in_array($scheme,['http','https'],true)||!in_array($port,[80,443],true)||isset($u['user'])||isset($u['pass'])||!preg_match('/^[a-z0-9.-]+\.[a-z0-9-]+$/i',$host)||str_ends_with($host,'.local'))throw new RuntimeException('Unsafe or unsupported URL.');
  if(preg_match('/(^|\.)(instagram\.com|facebook\.com|linkedin\.com|tiktok\.com|x\.com|twitter\.com|google\.com|goo\.gl)$/',$host))throw new RuntimeException('Platform access restricted or listing requires verification. Paste details or use web research.');
  $ips=gethostbynamel($host)?:[];if(!$ips||count(array_filter($ips,[self::class,'publicIp']))!==count($ips))throw new RuntimeException('Private or unresolved network address.');
  $body='';$ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RESOLVE=>[$host.':'.$port.':'.$ips[0]],CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROXY=>'',CURLOPT_PROTOCOLS=>CURLPROTO_HTTP|CURLPROTO_HTTPS,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>10,CURLOPT_USERAGENT=>'AIWebsiteBuilder/1.0',CURLOPT_WRITEFUNCTION=>function($ch,$chunk)use(&$body){if(strlen($body)+strlen($chunk)>1000000)return 0;$body.=$chunk;return strlen($chunk);}]);
  $ok=curl_exec($ch);$code=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$type=curl_getinfo($ch,CURLINFO_CONTENT_TYPE);curl_close($ch);
  if(!$ok||$code<200||$code>=300||!preg_match('~text/(html|plain)~i',(string)$type))throw new RuntimeException('Source unavailable, blocked or redirected. Paste the relevant information manually.');
  $body=preg_replace('~<(script|style|noscript)\b[^>]*>.*?</\1>~is',' ',$body);return mb_substr(trim(preg_replace('/\s+/u',' ',html_entity_decode(strip_tags($body),ENT_QUOTES|ENT_HTML5,'UTF-8'))??''),0,18000);
 }
}
