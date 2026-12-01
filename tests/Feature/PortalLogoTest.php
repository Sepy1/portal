<?php

namespace Tests\Feature;

use App\Models\PortalSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_configured_company_identity_is_displayed_on_login_pages_and_admin_sidebar(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portal-branding/logos/company.png', 'logo');
        Storage::disk('public')->put('portal-branding/login-logos/login.png', 'login-logo');
        Storage::disk('public')->put('portal-branding/page-backgrounds/login.jpg', 'background');
        PortalSetting::create([
            'company_name' => 'BKK Jateng',
            'company_logo_path' => 'portal-branding/logos/company.png',
            'login_logo_path' => 'portal-branding/login-logos/login.png',
            'page_background_path' => 'portal-branding/page-backgrounds/login.jpg',
        ]);
        $user = User::factory()->create();
        $logoUrl = Storage::url('portal-branding/logos/company.png');
        $loginLogoUrl = Storage::url('portal-branding/login-logos/login.png');
        $backgroundUrl = Storage::url('portal-branding/page-backgrounds/login.jpg');

        $this->get(route('portal.login'))
            ->assertOk()
            ->assertSee('alt="Logo BKK Jateng"', false)
            ->assertSee($loginLogoUrl, false)
            ->assertDontSee($logoUrl, false)
            ->assertSee($backgroundUrl, false)
            ->assertSee('has-configured-background', false);

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('alt="Logo BKK Jateng"', false)
            ->assertSee($loginLogoUrl, false)
            ->assertDontSee($logoUrl, false)
            ->assertSee($backgroundUrl, false)
            ->assertSee('has-configured-background', false);

        $this->actingAs($user)
            ->get(route('admin.applications.index'))
            ->assertOk()
            ->assertSee('alt="Logo BKK Jateng"', false)
            ->assertSee($logoUrl, false)
            ->assertDontSee($loginLogoUrl, false)
            ->assertSee('company-brand-lockup-sidebar', false);

        $this->withSession([
            'portal_access_token' => 'encrypted-token',
            'portal_user' => ['full_name' => 'Portal User', 'job_position' => 'Staf'],
        ])->get(route('portal.index'))
            ->assertOk()
            ->assertSee($loginLogoUrl, false)
            ->assertSee('portal-brand-logo', false)
            ->assertSee('portal-page', false);
    }

    public function test_admin_can_upload_and_remove_login_logo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('name="login_logo"', false)
            ->assertSee('Logo login');

        $this->actingAs($user)
            ->put(route('admin.settings.update'), [
                'company_name' => 'BKK Jateng',
                'login_logo' => UploadedFile::fake()->image('login-logo.png'),
            ])
            ->assertRedirect();

        $settings = PortalSetting::firstOrFail();
        $this->assertNotNull($settings->login_logo_path);
        Storage::disk('public')->assertExists($settings->login_logo_path);

        $this->get(route('portal.login'))
            ->assertOk()
            ->assertSee(Storage::url($settings->login_logo_path), false);

        $loginLogoPath = $settings->login_logo_path;

        $this->actingAs($user)
            ->put(route('admin.settings.update'), [
                'company_name' => 'BKK Jateng',
                'remove_login_logo' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('portal_settings', [
            'id' => $settings->id,
            'login_logo_path' => null,
        ]);
        Storage::disk('public')->assertMissing($loginLogoPath);
    }

    public function test_invalid_login_logo_is_rejected_without_replacing_current_logo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portal-branding/login-logos/current.png', 'logo');
        PortalSetting::create([
            'company_name' => 'BKK Jateng',
            'login_logo_path' => 'portal-branding/login-logos/current.png',
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'company_name' => 'BKK Jateng',
                'login_logo' => UploadedFile::fake()->create('logo.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors('login_logo');

        $this->assertDatabaseHas('portal_settings', [
            'login_logo_path' => 'portal-branding/login-logos/current.png',
        ]);
        Storage::disk('public')->assertExists('portal-branding/login-logos/current.png');
    }

    public function test_admin_can_upload_company_logo_without_displaying_it_on_portal(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('name="company_logo"', false)
            ->assertSee('enctype="multipart/form-data"', false);

        $this->actingAs($user)
            ->put(route('admin.settings.update'), [
                'company_name' => 'BKK Jateng',
                'company_logo' => UploadedFile::fake()->image('logo.png'),
            ])
            ->assertRedirect();

        $settings = PortalSetting::firstOrFail();
        $this->assertNotNull($settings->company_logo_path);
        Storage::disk('public')->assertExists($settings->company_logo_path);

        $this->withSession([
            'portal_access_token' => 'encrypted-token',
            'portal_user' => ['full_name' => 'Portal User', 'job_position' => 'Staf'],
        ])->get(route('portal.index'))
            ->assertOk()
            ->assertDontSee('company-branding', false)
            ->assertDontSee('alt="Logo BKK Jateng"', false)
            ->assertDontSee(asset(Storage::url($settings->company_logo_path)), false);
    }

    public function test_admin_can_remove_existing_company_logo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portal-branding/logos/current.png', 'logo');
        $settings = PortalSetting::create([
            'company_name' => 'BKK Jateng',
            'company_logo_path' => 'portal-branding/logos/current.png',
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.settings.update'), [
                'company_name' => 'BKK Jateng',
                'remove_company_logo' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('portal_settings', [
            'id' => $settings->id,
            'company_logo_path' => null,
        ]);
        Storage::disk('public')->assertMissing('portal-branding/logos/current.png');
    }

    public function test_invalid_company_logo_upload_is_rejected_without_replacing_current_logo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portal-branding/logos/current.png', 'logo');
        PortalSetting::create([
            'company_name' => 'BKK Jateng',
            'company_logo_path' => 'portal-branding/logos/current.png',
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'company_name' => 'BKK Jateng',
                'company_logo' => UploadedFile::fake()->create('logo.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors('company_logo');

        $this->assertDatabaseHas('portal_settings', [
            'company_name' => 'BKK Jateng',
            'company_logo_path' => 'portal-branding/logos/current.png',
        ]);
        Storage::disk('public')->assertExists('portal-branding/logos/current.png');
    }
}
