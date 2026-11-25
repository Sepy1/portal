@php
$paths=['users'=>'<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>','chart'=>'<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>','mail'=>'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>','headset'=>'<path d="M4 14v-2a8 8 0 0 1 16 0v2M18 19c0 1-1 2-2 2h-3M4 14a2 2 0 0 1 2-2h1v6H6a2 2 0 0 1-2-2zM20 14a2 2 0 0 0-2-2h-1v6h1a2 2 0 0 0 2-2z"/>','archive'=>'<path d="M4 7v13h16V7M2 3h20v4H2zM9 11h6"/>','dashboard'=>'<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>'];
@endphp
@php($logoOwner = isset($application) && $application instanceof \App\Models\InternalApplication ? $application : (isset($app) && $app instanceof \App\Models\InternalApplication ? $app : null))
@if($logoOwner && $logoOwner->logo_path)
<img class="uploaded-logo-image" src="{{ Storage::url($logoOwner->logo_path) }}" alt="Logo {{ $logoOwner->name }}">
@else
<svg viewBox="0 0 24 24" aria-hidden="true">{!! $paths[$icon] ?? $paths['dashboard'] !!}</svg>
@endif
