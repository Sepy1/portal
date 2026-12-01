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
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(): View
    {
        return view('admin.applications.index', ['applications' => InternalApplication::query()->orderBy('sort_order')->orderBy('name')->paginate(10)]);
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
        InternalApplication::create($data);

        return to_route('admin.applications.index')->with('success', 'Aplikasi berhasil ditambahkan.');
    }

    public function edit(InternalApplication $application): View
    {
        return view('admin.applications.edit', ['application' => $application, 'categories' => ApplicationCategory::query()->orderBy('name')->get()]);
    }

    public function update(Request $request, InternalApplication $application): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name'], $application->id);
        if ($request->hasFile('logo')) {
            if ($application->logo_path) {
                Storage::disk('public')->delete($application->logo_path);
            }$data['logo_path'] = $request->file('logo')->store('application-logos', 'public');
        }if ($request->boolean('remove_logo') && $application->logo_path) {
            Storage::disk('public')->delete($application->logo_path);
            $data['logo_path'] = null;
        }if ($request->hasFile('card_background')) {
            if ($application->card_background_path) {
                Storage::disk('public')->delete($application->card_background_path);
            }$data['card_background_path'] = $request->file('card_background')->store('card-backgrounds', 'public');
        }if ($request->boolean('remove_card_background') && $application->card_background_path) {
            Storage::disk('public')->delete($application->card_background_path);
            $data['card_background_path'] = null;
        }$application->update($data);

        return to_route('admin.applications.index')->with('success', 'Aplikasi berhasil diperbarui.');
    }

    public function destroy(InternalApplication $application): RedirectResponse
    {
        if ($application->logo_path) {
            Storage::disk('public')->delete($application->logo_path);
        }if ($application->card_background_path) {
            Storage::disk('public')->delete($application->card_background_path);
        }$application->delete();

        return to_route('admin.applications.index')->with('success', 'Aplikasi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100'], 'description' => ['required', 'string', 'max:1000'], 'url' => ['required', 'url:http,https', 'max:2048'], 'category' => ['required', 'string', 'exists:application_categories,name'], 'status' => ['required', Rule::in(['Aktif', 'Pemeliharaan'])], 'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'], 'sort_order' => ['required', 'integer', 'min:0', 'max:9999'], 'launch_mode' => ['required', Rule::in(['iframe', 'new_tab'])], 'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'], 'card_background' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:3072']]);
        $data['is_embeddable'] = $data['launch_mode'] === 'iframe';
        unset($data['launch_mode'], $data['logo'], $data['card_background']);

        return $data;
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
