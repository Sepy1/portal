<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use SensitiveParameter;

class SsoClient
{
    /** @return array{token: string, profile: array<string, mixed>}|null */
    public function authenticate(string $employeeId, #[SensitiveParameter] string $password): ?array
    {
        $loginResponse = $this->request()->post('auth/login', [
            'id_peg' => $employeeId,
            'password' => $password,
            'type' => $this->loginType(),
        ]);

        if (! $loginResponse->successful()) {
            Log::warning('Portal SSO login failed.', [
                'endpoint' => 'auth/login',
                'http_status' => $loginResponse->status(),
                'api_status' => $loginResponse->json('status'),
                'api_message' => $this->responseMessage($loginResponse),
                'employee_id' => Str::mask($employeeId, '*', 2),
            ]);

            return null;
        }

        $token = $loginResponse->json('data.token');

        if (! is_string($token) || $token === '') {
            Log::error('Portal SSO login response did not contain a valid token.', [
                'endpoint' => 'auth/login',
                'http_status' => $loginResponse->status(),
                'api_status' => $loginResponse->json('status'),
                'api_message' => $this->responseMessage($loginResponse),
                'employee_id' => Str::mask($employeeId, '*', 2),
            ]);

            throw new RuntimeException('Respons login SSO tidak memuat token yang valid.');
        }

        $profileResponse = $this->request()->withToken($token)->get('auth/whoami');
        $profile = $profileResponse->json('data');

        if (! $profileResponse->successful() || ! is_array($profile)) {
            Log::error('Portal SSO profile request failed.', [
                'endpoint' => 'auth/whoami',
                'http_status' => $profileResponse->status(),
                'api_status' => $profileResponse->json('status'),
                'api_message' => $this->responseMessage($profileResponse),
                'employee_id' => Str::mask($employeeId, '*', 2),
            ]);

            throw new RuntimeException('Profil pengguna tidak dapat diambil dari SSO.');
        }

        return ['token' => $token, 'profile' => $profile];
    }

    private function responseMessage(Response $response): ?string
    {
        $message = $response->json('message');

        return is_string($message) && $message !== ''
            ? Str::limit($message, 250)
            : null;
    }

    private function request(): PendingRequest
    {
        $baseUrl = config('services.portal_sso.base_url');
        $app = config('services.portal_sso.app');
        $appToken = config('services.portal_sso.app_token');

        if (! is_string($baseUrl) || ! is_string($app) || ! is_string($appToken) || $appToken === '') {
            throw new RuntimeException('Konfigurasi SSO portal belum lengkap.');
        }

        return Http::baseUrl(rtrim($baseUrl, '/').'/')
            ->withOptions(['verify' => (bool) config('services.portal_sso.verify_ssl', true)])
            ->acceptJson()
            ->asJson()
            ->withHeaders(['App' => $app, 'X-App-Token' => $appToken])
            ->connectTimeout(5)
            ->timeout(15);
    }

    private function loginType(): string
    {
        $loginType = config('services.portal_sso.login_type', 'prod');

        if (! is_string($loginType) || ! in_array($loginType, ['prod', 'dev'], true)) {
            throw new RuntimeException('Konfigurasi tipe login SSO harus prod atau dev.');
        }

        return $loginType;
    }
}
