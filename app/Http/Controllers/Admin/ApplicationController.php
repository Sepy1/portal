<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationCategory;
use App\Models\InternalApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $channel = $request->string('channel')->toString();
        $applications = InternalApplication::query()
            ->when(in_array($channel, ['portal', 'store'], true), fn ($query) => $query->where('distribution_channel', $channel))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.applications.index', compact('applications', 'channel'));
    }

    public function create(): View
    {
        return view('admin.applications.create', ['application' => new InternalApplication, 'categories' => ApplicationCategory::query()->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['logo_path'] = $request->file('logo')?->store('application-logos', 'public');
        $data['card_background_path'] = $request->file('card_background')?->store('card-backgrounds', 'public');
        if ($request->hasFile('apk')) {
            $data = [...$data, ...$this->storeApk($request)];
        }
        $application = InternalApplication::create($data);
        if ($application->distribution_channel === 'store') {
            $this->syncCurrentVersion($application, $request);
        }

        return to_route('admin.applications.index')->with('success', 'Aplikasi berhasil ditambahkan.');
    }

    public function edit(InternalApplication $application): View
    {
        return view('admin.applications.edit', ['application' => $application->load('versions.uploader'), 'categories' => ApplicationCategory::query()->orderBy('name')->get()]);
    }

    public function update(Request $request, InternalApplication $application): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name'], $application->id);
        if ($request->hasFile('logo')) {
            if ($application->logo_path) {
                Storage::disk('public')->delete($application->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('application-logos', 'public');
        }
        if ($request->boolean('remove_logo') && $application->logo_path) {
            Storage::disk('public')->delete($application->logo_path);
            $data['logo_path'] = null;
        }
        if ($request->hasFile('card_background')) {
            if ($application->card_background_path) {
                Storage::disk('public')->delete($application->card_background_path);
            }
            $data['card_background_path'] = $request->file('card_background')->store('card-backgrounds', 'public');
        }
        if ($request->boolean('remove_card_background') && $application->card_background_path) {
            Storage::disk('public')->delete($application->card_background_path);
            $data['card_background_path'] = null;
        }
        if ($request->hasFile('apk')) {
            $data = [...$data, ...$this->storeApk($request)];
        }
        if ($request->boolean('remove_apk') && $application->apk_path) {
            Storage::disk('local')->delete($application->apk_path);
            $data['apk_path'] = null;
            $data['apk_original_name'] = null;
            $data['apk_size'] = null;
        }
        $application->update($data);
        if ($application->distribution_channel === 'store') {
            $this->syncCurrentVersion($application, $request);
        }

        return to_route('admin.applications.index')->with('success', 'Aplikasi berhasil diperbarui.');
    }

    public function destroy(InternalApplication $application): RedirectResponse
    {
        if ($application->logo_path) {
            Storage::disk('public')->delete($application->logo_path);
        }
        if ($application->card_background_path) {
            Storage::disk('public')->delete($application->card_background_path);
        }
        $apkPaths = $application->versions()->whereNotNull('apk_path')->pluck('apk_path')->push($application->apk_path)->filter()->unique();
        Storage::disk('local')->delete($apkPaths->all());
        $application->delete();

        return to_route('admin.applications.index')->with('success', 'Aplikasi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100'], 'distribution_channel' => ['required', Rule::in(['portal', 'store'])], 'description' => ['required', 'string', 'max:1000'], 'url' => ['nullable', 'required_if:distribution_channel,portal', 'url:http,https', 'max:2048'], 'download_url' => ['nullable', 'url:http,https', 'max:2048'], 'version' => ['nullable', 'required_if:distribution_channel,store', 'string', 'max:40'], 'release_notes' => ['nullable', 'string', 'max:5000'], 'apk' => ['nullable', 'file', 'extensions:apk', 'max:204800'], 'category' => ['required', 'string', 'exists:application_categories,name'], 'status' => ['required', Rule::in(['Aktif', 'Pemeliharaan'])], 'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'], 'sort_order' => ['required', 'integer', 'min:0', 'max:9999'], 'launch_mode' => ['nullable', 'required_if:distribution_channel,portal', Rule::in(['iframe', 'new_tab'])], 'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'], 'card_background' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:3072']]);
        $data['is_embeddable'] = $data['distribution_channel'] === 'portal' && $data['launch_mode'] === 'iframe';
        unset($data['launch_mode'], $data['logo'], $data['card_background'], $data['apk']);

        $application = $request->route('application');
        $hasStoredApk = $application instanceof InternalApplication && $application->apk_path && ! $request->boolean('remove_apk');
        if ($data['distribution_channel'] === 'store' && ! $request->hasFile('apk') && ! $hasStoredApk && empty($data['download_url'])) {
            throw ValidationException::withMessages([
                'apk' => 'Unggah file APK atau isi link unduhan alternatif untuk aplikasi BKK Store.',
            ]);
        }

        return $data;
    }

    /** @return array{apk_path: string, apk_original_name: string, apk_size: int} */
    private function storeApk(Request $request): array
    {
        $apk = $request->file('apk');

        return [
            'apk_path' => $apk->store('application-apks', 'local'),
            'apk_original_name' => $apk->getClientOriginalName(),
            'apk_size' => $apk->getSize(),
        ];
    }

    private function syncCurrentVersion(InternalApplication $application, Request $request): void
    {
        $application->versions()->where('version', '!=', $application->version)->update(['is_current' => false]);
        $version = $application->versions()->firstOrNew(['version' => $application->version]);
        $previousApkPath = $version->apk_path;
        $version->fill([
            'apk_path' => $application->apk_path,
            'apk_original_name' => $application->apk_original_name,
            'apk_size' => $application->apk_size,
            'download_url' => $application->download_url,
            'changelog' => $application->release_notes,
            'is_current' => true,
            'uploaded_by' => $request->user()?->id,
        ]);
        if (! $version->exists || $request->hasFile('apk')) {
            $version->published_at = now();
        }
        $version->save();

        if ($request->hasFile('apk') && $previousApkPath && $previousApkPath !== $version->apk_path && ! $application->versions()->where('apk_path', $previousApkPath)->exists()) {
            Storage::disk('local')->delete($previousApkPath);
        }
    }

    private function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $base = Str::slug($name) ?: 'aplikasi';
        $slug = $base;
        $number = 2;
        while (InternalApplication::where('slug', $slug)->when($exceptId, fn ($q) => $q->whereKeyNot($exceptId))->exists()) {
            $slug = $base.'-'.$number++;
        }

        return $slug;
    }
}
