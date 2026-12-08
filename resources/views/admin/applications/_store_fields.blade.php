<div class="form-card store-fields-card" @if(old('distribution_channel', $application->distribution_channel ?: 'portal') !== 'store') hidden @endif>
    <div class="form-grid">
        <label>Versi APK
            <input name="version" value="{{ old('version', $application->version) }}" maxlength="40" placeholder="Contoh: 2.4.1">
            <small>Wajib diisi saat mengunggah APK atau memakai link unduhan.</small>
        </label>
        <label>File APK
            <input type="file" name="apk" accept=".apk,application/vnd.android.package-archive">
            <small>Maksimal 200 MB. APK baru akan menggantikan file yang sedang aktif.</small>
        </label>
        @if($application->apk_path)
            <div class="current-apk full-field">
                <div><strong>{{ $application->apk_original_name }}</strong><small>{{ Number::fileSize($application->apk_size ?? 0) }} · Versi {{ $application->version }}</small></div>
                <label><input type="checkbox" name="remove_apk" value="1"> Hapus APK saat ini</label>
            </div>
        @endif
        <label class="full-field">Link unduhan alternatif
            <input type="url" name="download_url" value="{{ old('download_url', $application->download_url) }}" placeholder="https://download.example.go.id/app.apk">
            <small>Opsional. Digunakan bila tidak ada file APK yang diunggah.</small>
        </label>
        <label class="full-field">Changelog versi
            <textarea name="release_notes" maxlength="5000" rows="4" placeholder="Fitur baru, perbaikan, dan informasi pembaruan...">{{ old('release_notes', $application->release_notes) }}</textarea>
        </label>
    </div>
</div>
