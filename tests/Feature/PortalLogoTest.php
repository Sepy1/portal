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

        $this->get(route('portal.index'))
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
