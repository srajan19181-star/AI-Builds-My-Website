<?php
namespace Tests\Unit;
use App\Services\WebsiteRules;
use PHPUnit\Framework\TestCase;
class WebsiteRulesTest extends TestCase {
 public function test_rejects_unsupported_evidence():void{$this->assertSame([],WebsiteRules::evidenceFacts([['field'=>'phone','value'=>'999','source_id'=>1,'quote'=>'999']],[['id'=>1,'text'=>'No phone']]));}
 public function test_detects_phone_conflict():void{$this->assertSame(['phone'],WebsiteRules::conflicts([['field'=>'phone','value'=>'111'],['field'=>'phone','value'=>'222']]));}
 public function test_invalid_heading_rejected():void{$f=[['field'=>'name','value'=>'Example']];$d=WebsiteRules::defaults($f,'restaurant');$d['sections'][0]['heading']='Best in the world';$this->expectException(\InvalidArgumentException::class);WebsiteRules::validateDraft($d,$f,[]);}
}
