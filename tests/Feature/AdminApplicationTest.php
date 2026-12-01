<?php

namespace Tests\Feature;

use App\Models\ApplicationCategory;
use App\Models\InternalApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_require_login(): void
    {
        $this->get('/admin/applications')->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_ignores_portal_intended_url_and_redirects_to_admin_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->withSession(['url.intended' => route('portal.index')])
            ->post(route('admin.login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ]);

        $response->assertRedirect(route('admin.applications.index'))
            ->assertSessionMissing('url.intended');
        $this->assertAuthenticatedAs($user);
    }

    public function test_first_admin_can_be_created_once(): void
    {
        $this->post('/admin/setup', ['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password-kuat', 'password_confirmation' => 'password-kuat'])->assertRedirect(route('admin.applications.index'));
        $this->assertDatabaseHas('users', ['email' => 'admin@example.com']);
        $this->post('/admin/setup', ['name' => 'Lain', 'email' => 'lain@example.com', 'password' => 'password-kuat', 'password_confirmation' => 'password-kuat'])->assertForbidden();
    }

    public function test_authenticated_admin_can_manage_applications(): void
    {
        $user = User::factory()->create();
        ApplicationCategory::create(['name' => 'Layanan']);
        $this->actingAs($user)->post('/admin/applications', ['name' => 'Portal Baru', 'description' => 'Deskripsi portal baru', 'url' => 'https://example.org', 'category' => 'Layanan', 'status' => 'Aktif', 'color' => '#2563EB', 'sort_order' => 1, 'launch_mode' => 'iframe'])->assertRedirect(route('admin.applications.index'));
        $app = InternalApplication::where('name', 'Portal Baru')->firstOrFail();
        $this->assertTrue($app->is_embeddable);
        $this->actingAs($user)->put(route('admin.applications.update', $app), ['name' => 'Portal Baru 2', 'description' => 'Deskripsi baru', 'url' => 'https://example.org', 'category' => 'Layanan', 'status' => 'Aktif', 'color' => '#2563EB', 'sort_order' => 2, 'launch_mode' => 'new_tab'])->assertRedirect();
        $this->assertDatabaseHas('internal_applications', ['id' => $app->id, 'name' => 'Portal Baru 2', 'is_embeddable' => false]);
        $this->actingAs($user)->delete(route('admin.applications.destroy', $app))->assertRedirect();
        $this->assertDatabaseMissing('internal_applications', ['id' => $app->id]);
    }

    public function test_authenticated_admin_can_update_company_identity(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('admin.settings.update'), ['company_name' => 'BKK Jateng'])->assertRedirect();
        $this->assertDatabaseHas('portal_settings', ['company_name' => 'BKK Jateng']);
    }
}
