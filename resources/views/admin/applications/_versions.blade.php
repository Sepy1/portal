<section class="version-history">
    <div class="version-history-heading"><div><h2>Riwayat versi</h2><p>Kelola APK dan changelog yang pernah diterbitkan.</p></div><span>{{ $application->versions->count() }} versi</span></div>
    <div class="admin-table-wrap"><table class="admin-table">
        <thead><tr><th>Versi</th><th>Dirilis</th><th>APK</th><th>Changelog</th><th>Pengunggah</th><th></th></tr></thead>
        <tbody>@forelse($application->versions as $version)<tr>
            <td><strong>{{ $version->version }}</strong> @if($version->is_current)<span class="version-current">Aktif</span>@endif</td>
            <td>{{ $version->published_at?->timezone('Asia/Jakarta')->format('d M Y H:i') ?: '-' }}</td>
            <td>@if($version->apk_original_name)<strong>{{ $version->apk_original_name }}</strong><br><small>{{ Number::fileSize($version->apk_size ?? 0) }}</small>@elseif($version->download_url)<a class="table-url" href="{{ $version->download_url }}" target="_blank" rel="noopener noreferrer">Link eksternal</a>@else - @endif</td>
            <td class="version-changelog">{{ $version->changelog ?: '-' }}</td><td>{{ $version->uploader?->name ?: 'Sistem' }}</td>
            <td><div class="row-actions">@if(! $version->is_current)<form method="POST" action="{{ route('admin.applications.versions.activate', [$application, $version]) }}">@csrf<button class="activate-version" type="submit">Aktifkan</button></form><form method="POST" action="{{ route('admin.applications.versions.destroy', [$application, $version]) }}" onsubmit="return confirm('Hapus riwayat versi {{ $version->version }}?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form>@endif</div></td>
        </tr>@empty<tr><td colspan="6" class="empty-table">Belum ada riwayat versi.</td></tr>@endforelse</tbody>
    </table></div>
</section>
