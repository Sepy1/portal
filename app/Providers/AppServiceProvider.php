<?php

namespace App\Providers;

use App\Models\PortalSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer([
            'portal.login',
            'admin.login',
            'admin.setup',
            'admin.layout',
        ], function (ViewInstance $view): void {
            $settings = PortalSetting::current();

            $view->with('companyIdentity', [
                'name' => $settings->company_name,
                'logo_url' => $settings->company_logo_path
                    ? Storage::url($settings->company_logo_path)
                    : null,
                'login_logo_url' => $settings->login_logo_path
                    ? Storage::url($settings->login_logo_path)
                    : ($settings->company_logo_path ? Storage::url($settings->company_logo_path) : null),
                'background_url' => $settings->page_background_path
                    ? asset(Storage::url($settings->page_background_path))
                    : null,
            ]);
        });

        RateLimiter::for('portal-login', function (Request $request): Limit {
            return Limit::perMinute(5)->by(
                Str::lower($request->string('id_pegawai')->toString()).'|'.$request->ip(),
            );
        });
    }
}
