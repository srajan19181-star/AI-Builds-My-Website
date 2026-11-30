<?php
namespace App\Services;
use InvalidArgumentException;
class WebsiteRules {
 const FIELDS=['name','city','address','phone','email','hours','service','product','price','description','social','website','menu_item'];
 const TYPES=['hero','about','services','menu','gallery','contact'];
 const THEMES=['hospitality','lifestyle','professional','retail','minimal'];
 const HEADINGS=['hero'=>['Welcome','Discover our business','Made for you'],'about'=>['About us','Our business','Get to know us'],'services'=>['Our services','Explore our services','What we offer'],'menu'=>['Menu & pricing','Explore our menu','Products & pricing'],'gallery'=>['Gallery','A closer look','Explore our photos'],'contact'=>['Get in touch','Contact us','Visit us']];
 public static function evidenceFacts(array $facts,array $evidence): array {
  $byId=array_column($evidence,null,'id');$out=[];
  foreach(array_slice($facts,0,45) as $f){if(!is_array($f)||!in_array($f['field']??'',self::FIELDS,true)||!is_int($f['source_id']??null)||!isset($byId[$f['source_id']]))continue;$v=$f['value']??null;$q=$f['quote']??null;if(!is_string($v)||!is_string($q)||!trim($v)||strlen($v)>1500||strlen($q)>2500||!str_contains($q,$v)||!str_contains($byId[$f['source_id']]['text'],$q))continue;$out[]=['field'=>$f['field'],'value'=>$v,'source_id'=>$f['source_id'],'quote'=>$q,'entity'=>is_string($f['entity']??null)?substr($f['entity'],0,300):'Unspecified'];}
  return $out;
 }
 public static function deduplicate(array $facts): array {
  $out=[];foreach($facts as $f){$raw=trim($f['field'].'|'.$f['value']);$key=function_exists('mb_strtolower')?mb_strtolower($raw):strtolower($raw);if(!isset($out[$key])){$out[$key]=$f;$out[$key]['evidence_sources']=[];}if(isset($f['source_id']))$out[$key]['evidence_sources'][]=$f['source_id'];}return array_values($out);
 }
 public static function conflicts(array $facts): array { $groups=[];foreach($facts as $f){if(in_array($f['field'],['name','city','address','phone','email','hours'],true))$groups[$f['field']][]=strtolower(trim($f['value']));}return array_keys(array_filter($groups,fn($v)=>count(array_unique($v))>1)); }
 public static function defaults(array $approved,string $category,array $photos=[]): array {
  $theme=match($category){'restaurant'=>'hospitality','salon'=>'lifestyle','retail'=>'retail','professional'=>'professional',default=>'minimal'};
  $sections=[];foreach(self::TYPES as $type){$fields=match($type){'hero'=>['name','city'],'about'=>['description'],'services'=>['service'],'menu'=>['menu_item','product','price'],'contact'=>['address','phone','email','hours','social','website'],default=>[]};$ids=[];foreach($approved as $i=>$f)if(in_array($f['field'],$fields,true))$ids[]=$i;if(!$ids&&$type!=='hero'&&($type!=='gallery'||!$photos))continue;$sections[]=['id'=>bin2hex(random_bytes(6)),'type'=>$type,'heading'=>self::HEADINGS[$type][0],'fact_ids'=>$ids,'asset_ids'=>$type==='gallery'?$photos:[],'enabled'=>true];}
  return ['theme'=>$theme,'sections'=>$sections,'facts'=>array_values($approved)];
 }
 public static function applyLayoutPlan(array $plan,array $draft,array $approved,array $photos): array {
  if(!in_array($plan['theme']??null,self::THEMES,true)||!is_array($plan['sections']??null))throw new InvalidArgumentException('Invalid AI layout plan.');
  $existing=array_column($draft['sections'],null,'type');$ordered=[];
  foreach($plan['sections'] as $choice){
   if(!is_array($choice)||!is_string($choice['type']??null)||!isset($existing[$choice['type']])||isset($ordered[$choice['type']]))throw new InvalidArgumentException('Invalid or duplicate layout section.');
   $type=$choice['type'];$heading=$choice['heading']??null;
   if(!in_array($heading,self::HEADINGS[$type],true))throw new InvalidArgumentException('Unsupported AI heading.');
   $section=$existing[$type];$section['heading']=$heading;$ordered[$type]=$section;
  }
  if(count($ordered)!==count($existing))throw new InvalidArgumentException('AI layout omitted a required section.');
  // Keep the hero first; retain all server-owned identifiers, approved facts and assets.
  $hero=$ordered['hero'];unset($ordered['hero']);
  return self::validateDraft(['theme'=>$plan['theme'],'sections'=>[$hero,...array_values($ordered)]],$approved,$photos);
 }
 public static function validateDraft(array $draft,array $approved,array $photos): array {
  if(!in_array($draft['theme']??'',self::THEMES,true)||!is_array($draft['sections']??null)||count($draft['sections'])>20)throw new InvalidArgumentException('Invalid website structure.');$out=[];$ids=[];
  foreach($draft['sections'] as $s){if(!is_array($s))throw new InvalidArgumentException('Invalid section.');$type=$s['type']??'';$id=$s['id']??'';if(!in_array($type,self::TYPES,true)||!is_string($id)||!preg_match('/^[a-zA-Z0-9_-]{1,40}$/',$id)||isset($ids[$id]))throw new InvalidArgumentException('Invalid section.');$ids[$id]=true;
   $heading=$s['heading']??'';if(!is_string($heading)||!in_array($heading,self::HEADINGS[$type],true))throw new InvalidArgumentException('Choose a supported heading or update verified facts.');
   $f=$s['fact_ids']??[];$a=$s['asset_ids']??[];if(!is_array($f)||!is_array($a)||count($f)>100||count($a)>20)throw new InvalidArgumentException('Invalid references.');foreach($f as $i)if(!is_int($i)||!isset($approved[$i]))throw new InvalidArgumentException('Unknown fact.');foreach($a as $i)if(!is_int($i)||!in_array($i,$photos,true))throw new InvalidArgumentException('Unknown image.');$out[]=['id'=>$id,'type'=>$type,'heading'=>$heading,'fact_ids'=>array_values(array_unique($f)),'asset_ids'=>array_values(array_unique($a)),'enabled'=>(bool)($s['enabled']??true)];}
  if(!array_filter($out,fn($s)=>$s['type']==='hero'&&$s['enabled']))throw new InvalidArgumentException('Keep a visible hero section.');return ['theme'=>$draft['theme'],'sections'=>$out,'facts'=>array_values($approved)];
 }
}
