<?php

namespace App\Http\Controllers;

use App\Models\InternalApplication;
use App\Models\PortalSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function index(): View
    {
        $applications = InternalApplication::query()->orderBy('sort_order')->orderBy('name')->get();

        return view('portal.index', [
            'applications' => $applications,
            'categories' => $applications->pluck('category')->unique()->values(),
            'activeCount' => $applications->where('status', 'Aktif')->count(),
            'portalSettings' => PortalSetting::current(),
        ]);
    }

    public function show(InternalApplication $application): View|RedirectResponse
    {
        if (! $application->is_embeddable) {
            return redirect()->away($application->url);
        }

        return view('portal.show', compact('application'));
    }
}
