<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use RuntimeException;
class WebSearch {
 public function available(): bool {return trim((string)config('services.tavily.key'))!=='';}
 public function search(string $query): array {
  $r=Http::withToken(config('services.tavily.key'))->connectTimeout(5)->timeout(20)->post('https://api.tavily.com/search',['query'=>$query,'search_depth'=>'basic','max_results'=>5,'include_answer'=>false]);
  if(!$r->successful())throw new RuntimeException('Search provider HTTP '.$r->status());
  return array_values(array_filter($r->json('results',[]),fn($x)=>is_array($x)&&is_string($x['content']??null)&&trim($x['content'])&&filter_var($x['url']??'',FILTER_VALIDATE_URL)&&preg_match('~^https?://~i',$x['url'])));
 }
}
