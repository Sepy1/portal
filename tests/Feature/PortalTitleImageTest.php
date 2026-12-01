<?php

namespace Tests\Feature;

use App\Models\PortalSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalTitleImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_title_image_and_portal_displays_it(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('name="title_image"', false)
            ->assertSee('name="title_image_width"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertDontSee('name="title_text"', false);

        $this->actingAs($user)
            ->put(route('admin.settings.update'), [
                'company_name' => 'BKK Jateng',
                'title_image' => UploadedFile::fake()->image('title.png'),
                'company_logo' => UploadedFile::fake()->image('company-logo.png'),
                'title_image_width' => 520,
            ])
            ->assertRedirect();

        $settings = PortalSetting::firstOrFail();
        $this->assertNotNull($settings->title_image_path);
        $this->assertSame(520, $settings->title_image_width);
        Storage::disk('public')->assertExists($settings->title_image_path);

        $this->withSession([
            'portal_access_token' => 'encrypted-token',
            'portal_user' => ['full_name' => 'Portal User', 'job_position' => 'Staf'],
        ])->get(route('portal.index'))
            ->assertOk()
            ->assertSee('class="portal-title-image"', false)
            ->assertSee('--title-image-width:520px', false)
            ->assertSee('alt="Judul BKK Jateng"', false)
            ->assertSee(asset(Storage::url($settings->title_image_path)), false)
            ->assertDontSee('company-branding', false)
            ->assertDontSee('alt="Logo BKK Jateng"', false);
    }

    public function test_admin_cannot_save_title_image_width_outside_supported_range(): void
    {
        $user = User::factory()->create();
        $settings = PortalSetting::create([
            'company_name' => 'BKK Jateng',
            'title_image_width' => 360,
        ]);

        $this->actingAs($user)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'company_name' => 'BKK Jateng',
                'title_image_width' => 1001,
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors('title_image_width');

        $this->assertDatabaseHas('portal_settings', [
            'id' => $settings->id,
            'title_image_width' => 360,
        ]);
    }

    public function test_admin_can_remove_existing_title_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('portal-branding/title-images/current.png', 'image');
        $settings = PortalSetting::create([
            'company_name' => 'BKK Jateng',
            'title_image_path' => 'portal-branding/title-images/current.png',
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.settings.update'), [
                'company_name' => 'BKK Jateng',
                'remove_title_image' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('portal_settings', [
            'id' => $settings->id,
            'title_image_path' => null,
        ]);
        Storage::disk('public')->assertMissing('portal-branding/title-images/current.png');
    }
}
