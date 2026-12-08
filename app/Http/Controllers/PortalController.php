<?php

namespace App\Http\Controllers;

use App\Models\InternalApplication;
use App\Models\PortalSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortalController extends Controller
{
    public function index(): View
    {
        $applications = InternalApplication::query()->where('distribution_channel', 'portal')->orderBy('sort_order')->orderBy('name')->get();

        return view('portal.index', [
            'applications' => $applications,
            'categories' => $applications->pluck('category')->unique()->values(),
            'activeCount' => $applications->where('status', 'Aktif')->count(),
            'portalSettings' => PortalSetting::current(),
        ]);
    }

    public function show(InternalApplication $application): View|RedirectResponse
    {
        abort_unless($application->distribution_channel === 'portal', 404);

        if (! $application->is_embeddable) {
            return redirect()->away($application->url);
        }

        return view('portal.show', compact('application'));
    }

    public function store(): View
    {
        $applications = InternalApplication::query()
            ->where('distribution_channel', 'store')
            ->with('versions')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('portal.store', [
            'applications' => $applications,
            'categories' => $applications->pluck('category')->unique()->values(),
            'portalSettings' => PortalSetting::current(),
        ]);
    }

    public function download(InternalApplication $application): StreamedResponse|RedirectResponse
    {
        if ($application->distribution_channel !== 'store' || $application->status !== 'Aktif') {
            abort(404);
        }

        if ($application->apk_path) {
            return Storage::disk('local')->download(
                $application->apk_path,
                $application->apk_original_name ?: $application->slug.'.apk',
                [
                    'Content-Type' => 'application/vnd.android.package-archive',
                    'X-Content-Type-Options' => 'nosniff',
                ],
            );
        }

        if ($application->download_url) {
            return redirect()->away($application->download_url);
        }

        abort(404);
    }
}
