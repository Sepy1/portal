<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Mockery;
use Tests\TestCase;

class PortalAuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_portal_login(): void
    {
        $this->get(route('portal.index'))
            ->assertRedirect(route('portal.login'));
    }

    public function test_valid_sso_credentials_authenticate_user_and_fetch_profile(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://devsso.bkkjateng.co.id/api/auth/login' => Http::response([
                'status' => 200,
                'message' => 'Login berhasil',
                'data' => ['token' => 'jwt-token'],
            ]),
            'https://devsso.bkkjateng.co.id/api/auth/whoami' => Http::response([
                'status' => 200,
                'message' => 'OK',
                'data' => [
                    'employee_id' => '102-102',
                    'full_name' => 'ERIK PRATAMA YUDHA',
                    'job_position' => 'Staf Sistem dan Jaringan TI',
                ],
            ]),
        ]);

        $response = $this->post(route('portal.login.store'), [
            'id_pegawai' => '102-102',
            'password' => 'rahasia',
        ]);

        $response->assertRedirect(route('portal.index'))
            ->assertSessionHas('portal_access_token')
            ->assertSessionHas('portal_user.full_name', 'ERIK PRATAMA YUDHA');
        Http::assertSentCount(2);
        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://devsso.bkkjateng.co.id/api/auth/login'
                && $request->hasHeader('App', 'portal')
                && $request->hasHeader('X-App-Token')
                && $request['id_peg'] === '102-102'
                && $request['password'] === 'rahasia'
                && $request['type'] === 'prod';
        });
        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://devsso.bkkjateng.co.id/api/auth/whoami'
                && $request->hasHeader('Authorization', 'Bearer jwt-token');
        });
    }

    public function test_invalid_sso_credentials_return_login_error_without_authenticating(): void
    {
        Http::preventStrayRequests();
        Log::shouldReceive('warning')
            ->once()
            ->with('Portal SSO login failed.', Mockery::on(function (array $context): bool {
                return $context === [
                    'endpoint' => 'auth/login',
                    'http_status' => 401,
                    'api_status' => 401,
                    'api_message' => 'ID pegawai atau password salah',
                    'employee_id' => '10*****',
                ];
            }));
        Http::fake([
            'https://devsso.bkkjateng.co.id/api/auth/login' => Http::response([
                'status' => 401,
                'message' => 'ID pegawai atau password salah',
                'data' => null,
            ], 401),
        ]);

        $response = $this->from(route('portal.login'))->post(route('portal.login.store'), [
            'id_pegawai' => '102-102',
            'password' => 'salah-password',
        ]);

        $response->assertRedirect(route('portal.login'))
            ->assertSessionHasErrors('id_pegawai')
            ->assertSessionMissing('portal_access_token')
            ->assertSessionMissing('portal_user');
        Http::assertSentCount(1);
    }

    public function test_authenticated_portal_displays_name_and_job_position_in_topbar(): void
    {
        $response = $this->withSession($this->portalSession())->get(route('portal.index'));

        $response->assertOk()
            ->assertSee('ERIK PRATAMA YUDHA')
            ->assertSee('Staf Sistem dan Jaringan TI')
            ->assertSee(route('portal.logout'), false);
    }

    public function test_logout_clears_portal_session(): void
    {
        $response = $this->withSession($this->portalSession())->post(route('portal.logout'));

        $response->assertRedirect(route('portal.login'))
            ->assertSessionMissing('portal_access_token')
            ->assertSessionMissing('portal_user');
    }

    /** @return array<string, mixed> */
    private function portalSession(): array
    {
        return [
            'portal_access_token' => 'encrypted-token',
            'portal_user' => [
                'full_name' => 'ERIK PRATAMA YUDHA',
                'job_position' => 'Staf Sistem dan Jaringan TI',
            ],
        ];
    }
}
