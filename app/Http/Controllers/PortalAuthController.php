<?php

namespace App\Http\Controllers;

use App\Http\Requests\PortalLoginRequest;
use App\Services\SsoClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use RuntimeException;

class PortalAuthController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('portal_user')) {
            return to_route('portal.index');
        }

        return view('portal.login');
    }

    public function store(PortalLoginRequest $request, SsoClient $ssoClient): RedirectResponse
    {
        try {
            $authentication = $ssoClient->authenticate(
                $request->string('id_pegawai')->toString(),
                $request->string('password')->toString(),
            );
        } catch (ConnectionException|RuntimeException $exception) {
            report($exception);

            return back()->withErrors([
                'id_pegawai' => 'Layanan login sedang tidak tersedia. Silakan coba kembali.',
            ])->onlyInput('id_pegawai');
        }

        if ($authentication === null) {
            return back()->withErrors([
                'id_pegawai' => 'ID pegawai atau password tidak sesuai.',
            ])->onlyInput('id_pegawai');
        }

        $request->session()->regenerate();
        $request->session()->put([
            'portal_access_token' => Crypt::encryptString($authentication['token']),
            'portal_user' => $authentication['profile'],
        ]);

        return redirect()->intended(route('portal.index'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget(['portal_access_token', 'portal_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('portal.login');
    }
}
