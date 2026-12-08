@extends('layouts.app')
@section('title', 'BKK APP Store')
@section('content')
<div class="page-shell store-page">
    <header class="site-header portal-topbar store-topbar">
        <a class="brand portal-brand" href="{{ route('portal.index') }}">
            @if($portalSettings->login_logo_path)
                <img class="portal-brand-logo" src="{{ asset(Storage::url($portalSettings->login_logo_path)) }}" alt="Logo {{ $portalSettings->company_name }}">
            @else
                <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span></span><span><strong>PORTAL APLIKASI</strong><small>BKK JAWA TENGAH</small></span>
            @endif
        </a>
        <div class="header-actions">
            <nav class="portal-menu" aria-label="Menu portal"><a href="{{ route('portal.index') }}">Portal</a><a class="active" href="{{ route('portal.store') }}">BKK APP Store</a></nav>
            <div class="user-chip"><span class="avatar">{{ Str::upper(Str::substr(session('portal_user.full_name', 'P'), 0, 2)) }}</span><span><strong>{{ session('portal_user.full_name') }}</strong><small>{{ session('portal_user.job_position') }}</small></span></div>
            <form method="POST" action="{{ route('portal.logout') }}">@csrf<button class="logout-button" type="submit" aria-label="Keluar dari BKK APP Store">Keluar</button></form>
        </div>
    </header>
    <main class="store-main">
        <section class="store-catalog" aria-labelledby="store-heading">
            <div class="store-heading"><div><span>Aplikasi resmi</span><h2 id="store-heading">Jelajahi aplikasi</h2></div><label class="store-search"><span aria-hidden="true">⌕</span><input id="store-search" type="search" placeholder="Cari aplikasi..." autocomplete="off"></label></div>
            <div class="store-filters"><button class="store-filter active" type="button" data-store-category="semua">Semua</button>@foreach($categories as $category)<button class="store-filter" type="button" data-store-category="{{ Str::slug($category) }}">{{ $category }}</button>@endforeach</div>
            <div class="store-grid">
                @foreach($applications as $application)
                    <article class="store-card" data-store-name="{{ Str::lower($application->name.' '.$application->description) }}" data-store-category="{{ Str::slug($application->category) }}">
                        <div class="store-app-icon" style="--app-color:{{ $application->color }}">@if($application->logo_path)<img src="{{ asset(Storage::url($application->logo_path)) }}" alt="">@else @include('portal.partials.icon', ['icon' => $application->icon]) @endif</div>
                        <div class="store-card-copy"><span>{{ $application->category }}</span><h3>{{ $application->name }}</h3><p>{{ $application->description }}</p><small>{{ $application->version ? 'Versi '.$application->version : 'Versi belum tersedia' }}@if($application->apk_size) · {{ Number::fileSize($application->apk_size) }}@endif</small>@if($application->versions->isNotEmpty())<details class="release-notes"><summary>Changelog ({{ $application->versions->count() }})</summary><div class="store-changelog">@foreach($application->versions as $version)<section><strong>Versi {{ $version->version }} @if($version->is_current)<i>Aktif</i>@endif</strong><small>{{ $version->published_at?->timezone('Asia/Jakarta')->format('d M Y') }}</small><p>{{ $version->changelog ?: 'Tidak ada catatan perubahan.' }}</p></section>@endforeach</div></details>@endif</div>
                        <div class="store-card-action">
                            @if($application->status !== 'Aktif')
                                <button type="button" disabled>Pemeliharaan</button>
                            @elseif(($application->apk_path || $application->download_url) && $application->version)
                                <a class="store-download" href="{{ route('portal.store.download', $application) }}" data-app-key="{{ $application->slug }}" data-app-version="{{ $application->version }}" data-managed-apk="{{ $application->apk_path ? '1' : '0' }}">Instal</a>
                            @else
                                <button type="button" disabled>Belum tersedia</button>
                            @endif
                        </div>
                        <div class="store-download-progress" hidden><div class="store-progress-track"><span></span></div><small>Menyiapkan unduhan…</small></div>
                    </article>
                @endforeach
            </div>
            <div class="store-empty" id="store-empty" @if($applications->isNotEmpty()) hidden @endif><strong>Aplikasi tidak ditemukan</strong><p>Coba kata kunci atau kategori lain.</p></div>
        </section>
    </main>
</div>
@endsection
