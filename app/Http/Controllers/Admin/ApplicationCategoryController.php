<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => ApplicationCategory::query()
                ->withCount('applications')
                ->orderBy('name')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60', 'unique:application_categories,name'],
        ]);

        ApplicationCategory::query()->create($validated);

        return to_route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(ApplicationCategory $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, ApplicationCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:60',
                Rule::unique('application_categories', 'name')->ignore($category->id),
            ],
        ]);

        DB::transaction(function () use ($category, $validated): void {
            $category->applications()->update(['category' => $validated['name']]);
            $category->update($validated);
        });

        return to_route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(ApplicationCategory $category): RedirectResponse
    {
        if ($category->applications()->exists()) {
            return back()->withErrors([
                'category' => 'Kategori tidak dapat dihapus karena masih digunakan oleh aplikasi.',
            ]);
        }

        $category->delete();

        return to_route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
