<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{User,Business,Website};
use Illuminate\Support\Facades\Hash;
class WorkflowTest extends TestCase {use RefreshDatabase;
 public function test_owner_can_publish_and_private_draft_stays_private():void{$u=User::create(['name'=>'Owner','email'=>'owner@example.test','password'=>Hash::make('password123')]);$this->actingAs($u)->post('/businesses',['name'=>'Test Café','city'=>'Test City','category'=>'restaurant'])->assertRedirect();$b=Business::firstOrFail();$this->post(route('business.approve',$b),['identity'=>'1','identity_source'=>0,'manual'=>[['field'=>'name','value'=>'Test Café']]])->assertRedirect();$this->post(route('website.generate',$b),['mode'=>'template'])->assertRedirect();$w=Website::firstOrFail();$this->get(route('site',$w->slug))->assertNotFound();$this->post(route('website.publish',$w),['permission'=>'1'])->assertRedirect();$this->get(route('site',$w->slug))->assertOk()->assertSee('Test Café');$this->post(route('website.unpublish',$w))->assertRedirect();$this->get(route('site',$w->slug))->assertNotFound();}
 public function test_cross_account_access_denied():void{$u=User::create(['name'=>'A','email'=>'a@example.test','password'=>Hash::make('password123')]);$other=User::create(['name'=>'B','email'=>'b@example.test','password'=>Hash::make('password123')]);$b=$u->businesses()->create(['name'=>'Private','links'=>[]]);$this->actingAs($other)->get(route('business.show',$b))->assertForbidden();}
}
