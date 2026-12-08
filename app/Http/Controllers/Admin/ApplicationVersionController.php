<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationVersion;
use App\Models\InternalApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplicationVersionController extends Controller
{
    public function activate(InternalApplication $application, ApplicationVersion $version): RedirectResponse
    {
        abort_unless($version->internal_application_id === $application->id, 404);

        if (! $version->apk_path && ! $version->download_url) {
            return back()->withErrors(['version' => 'Versi ini tidak memiliki APK atau link unduhan.']);
        }

        DB::transaction(function () use ($application, $version): void {
            $application->versions()->update(['is_current' => false]);
            $version->update(['is_current' => true]);
            $application->update([
                'version' => $version->version,
                'apk_path' => $version->apk_path,
                'apk_original_name' => $version->apk_original_name,
                'apk_size' => $version->apk_size,
                'download_url' => $version->download_url,
                'release_notes' => $version->changelog,
            ]);
        });

        return back()->with('success', 'Versi '.$version->version.' berhasil diaktifkan.');
    }

    public function destroy(InternalApplication $application, ApplicationVersion $version): RedirectResponse
    {
        abort_unless($version->internal_application_id === $application->id, 404);

        if ($version->is_current) {
            return back()->withErrors(['version' => 'Versi aktif tidak dapat dihapus. Aktifkan versi lain terlebih dahulu.']);
        }

        if ($version->apk_path && ! $application->versions()->where('apk_path', $version->apk_path)->whereKeyNot($version->id)->exists()) {
            Storage::disk('local')->delete($version->apk_path);
        }

        $version->delete();

        return back()->with('success', 'Riwayat versi berhasil dihapus.');
    }
}
