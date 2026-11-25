<?php
namespace Tests\Feature;
use App\Models\InternalApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class PortalTest extends TestCase
{
 use RefreshDatabase;
 public function test_portal_displays_catalog():void{InternalApplication::create(['name'=>'SIMPEG','slug'=>'simpeg','description'=>'Aplikasi pegawai','url'=>'https://example.com','category'=>'Kepegawaian']);$this->get('/')->assertOk()->assertSee('SIMPEG')->assertSee('class="catalog-toolbar"',false)->assertSee('id="app-search"',false);}
 public function test_application_opens_in_viewer():void{$app=InternalApplication::create(['name'=>'E-Arsip','slug'=>'e-arsip','description'=>'Arsip digital','url'=>'https://example.com','category'=>'Administrasi']);$this->get(route('portal.show',$app))->assertOk()->assertSee('https://example.com')->assertSee('app-frame');}
}
