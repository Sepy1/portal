<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortalSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', ['settings' => PortalSetting::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = PortalSetting::current();
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:120'],
            'company_logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'login_logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'cropped_banner' => ['nullable', 'string'],
            'page_background' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'title_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:3072'],
            'title_image_width' => ['sometimes', 'integer', 'min:100', 'max:1000'],
        ]);

        $croppedBanner = $data['cropped_banner'] ?? null;
        unset($data['cropped_banner'], $data['company_logo'], $data['login_logo'], $data['page_background'], $data['title_image']);

        if ($croppedBanner) {
            $data['banner_background_path'] = $this->storeCroppedBanner($croppedBanner, $settings->banner_background_path);
        }

        if ($request->boolean('remove_background') && $settings->banner_background_path) {
            Storage::disk('public')->delete($settings->banner_background_path);
            $data['banner_background_path'] = null;
        }

        if ($request->hasFile('company_logo')) {
            $logoPath = $request->file('company_logo')->store('portal-branding/logos', 'public');

            if ($settings->company_logo_path) {
                Storage::disk('public')->delete($settings->company_logo_path);
            }

            $data['company_logo_path'] = $logoPath;
        } elseif ($request->boolean('remove_company_logo') && $settings->company_logo_path) {
            Storage::disk('public')->delete($settings->company_logo_path);
            $data['company_logo_path'] = null;
        }

        if ($request->hasFile('login_logo')) {
            $loginLogoPath = $request->file('login_logo')->store('portal-branding/login-logos', 'public');

            if ($settings->login_logo_path) {
                Storage::disk('public')->delete($settings->login_logo_path);
            }

            $data['login_logo_path'] = $loginLogoPath;
        } elseif ($request->boolean('remove_login_logo') && $settings->login_logo_path) {
            Storage::disk('public')->delete($settings->login_logo_path);
            $data['login_logo_path'] = null;
        }

        if ($request->hasFile('page_background')) {
            if ($settings->page_background_path) {
                Storage::disk('public')->delete($settings->page_background_path);
            }

            $data['page_background_path'] = $request->file('page_background')->store('portal-branding/page-backgrounds', 'public');
        }

        if ($request->boolean('remove_page_background') && $settings->page_background_path) {
            Storage::disk('public')->delete($settings->page_background_path);
            $data['page_background_path'] = null;
        }

        if ($request->hasFile('title_image')) {
            if ($settings->title_image_path) {
                Storage::disk('public')->delete($settings->title_image_path);
            }

            $data['title_image_path'] = $request->file('title_image')->store('portal-branding/title-images', 'public');
        }

        if ($request->boolean('remove_title_image') && $settings->title_image_path) {
            Storage::disk('public')->delete($settings->title_image_path);
            $data['title_image_path'] = null;
        }

        $settings->update($data);

        return back()->with('success', 'Identitas perusahaan berhasil diperbarui.');
    }

    private function storeCroppedBanner(string $dataUrl, ?string $oldPath): string
    {
        abort_unless(preg_match('/^data:image\/(jpeg|png|webp);base64,/', $dataUrl, $matches), 422, 'Format hasil crop tidak valid.');
        $binary = base64_decode(substr($dataUrl, strpos($dataUrl, ',') + 1), true);
        abort_if($binary === false || strlen($binary) > 5 * 1024 * 1024, 422, 'Ukuran hasil crop tidak valid.');
        $imageInfo = @getimagesizefromstring($binary);
        abort_unless($imageInfo && $imageInfo[0] === 2000 && $imageInfo[1] === 220, 422, 'Dimensi hasil crop harus 2000×220 px.');

        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        $path = 'portal-branding/banner-'.str()->uuid().'.jpg';
        Storage::disk('public')->put($path, $binary);

        return $path;
    }
}
