@props([
    'identity',
    'subtitle',
    'variant' => 'login',
    'logoUrl' => null,
])

@php
    $resolvedLogoUrl = $logoUrl ?? ($variant === 'sidebar' ? $identity['logo_url'] : $identity['login_logo_url']);
@endphp

<span {{ $attributes->class(['company-brand-lockup', 'company-brand-lockup-'.$variant]) }}>
    @if ($resolvedLogoUrl)
        <span class="company-brand-logo">
            <img src="{{ $resolvedLogoUrl }}" alt="Logo {{ $identity['name'] }}">
        </span>
    @else
        <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span></span>
    @endif
    @if ($variant === 'sidebar')
        <span class="company-brand-copy">
            <strong>{{ $identity['name'] }}</strong>
            <small>{{ $subtitle }}</small>
        </span>
    @endif
</span>
