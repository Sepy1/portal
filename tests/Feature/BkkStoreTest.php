<?php

namespace Tests\Feature;

use App\Models\InternalApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BkkStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_store_and_download_latest_application_version(): void
    {
        InternalApplication::create([
            'name' => 'BKK Mobile',
            'slug' => 'bkk-mobile',
            'distribution_channel' => 'store',
            'description' => 'Aplikasi layanan BKK.',
            'url' => 'https://app.example.test',
            'download_url' => 'https://download.example.test/bkk-mobile.apk',
            'version' => '2.4.1',
            'category' => 'Layanan',
        ]);

        $this->withSession($this->portalSession())
            ->get(route('portal.store'))
            ->assertOk()
            ->assertSee('BKK APP Store')
            ->assertSee('BKK Mobile')
            ->assertSee('Versi 2.4.1')
            ->assertSee('href="https://download.example.test/bkk-mobile.apk"', false)
            ->assertSee('data-app-version="2.4.1"', false);
    }

    public function test_store_requires_portal_authentication(): void
    {
        $this->get(route('portal.store'))->assertRedirect(route('portal.login'));
    }

    /** @return array<string, mixed> */
    private function portalSession(): array
    {
        return [
            'portal_access_token' => 'encrypted-token',
            'portal_user' => ['full_name' => 'Portal User', 'job_position' => 'Staf'],
        ];
    }
}
