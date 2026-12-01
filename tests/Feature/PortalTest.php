<?php

namespace Tests\Feature;

use App\Models\InternalApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal_displays_catalog(): void
    {
        InternalApplication::create(['name' => 'SIMPEG', 'slug' => 'simpeg', 'description' => 'Aplikasi pegawai', 'url' => 'https://example.com', 'category' => 'Kepegawaian']);
        $this->withSession($this->portalSession())->get('/')->assertOk()->assertSee('SIMPEG')->assertSee('class="catalog-toolbar"', false)->assertSee('id="app-search"', false);
    }

    public function test_application_opens_in_viewer(): void
    {
        $app = InternalApplication::create(['name' => 'E-Arsip', 'slug' => 'e-arsip', 'description' => 'Arsip digital', 'url' => 'https://example.com', 'category' => 'Administrasi', 'is_embeddable' => true]);
        $this->withSession($this->portalSession())->get(route('portal.show', $app))->assertOk()->assertSee('https://example.com')->assertSee('app-frame');
    }

    public function test_new_tab_application_links_directly_to_external_url(): void
    {
        $app = InternalApplication::create(['name' => 'Helpdesk', 'slug' => 'helpdesk', 'description' => 'Layanan bantuan', 'url' => 'https://helpdesk.example.com', 'category' => 'Layanan TI', 'is_embeddable' => false]);

        $this->withSession($this->portalSession())
            ->get(route('portal.index'))
            ->assertOk()
            ->assertSee('href="https://helpdesk.example.com"', false)
            ->assertSee('target="_blank"', false);

        $this->withSession($this->portalSession())
            ->get(route('portal.show', $app))
            ->assertRedirect('https://helpdesk.example.com');
    }

    /** @return array<string,mixed> */
    private function portalSession(): array
    {
        return ['portal_access_token' => 'encrypted-token', 'portal_user' => ['full_name' => 'Portal User', 'job_position' => 'Staf']];
    }
}
