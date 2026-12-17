{{--
    CIVIX KSA logo: camera viewfinder (four corner brackets, cyan→blue gradient),
    a white "C" in the centre and a small cyan focus dot.
    Usage: <x-logo />  ·  <x-logo size="lg" />  ·  <x-logo :text="false" />
--}}
@props(['size' => 'md', 'text' => true, 'href' => null])

@php
    // Unique gradient id so several logos on one page don't clash.
    $gid = 'civix-grad-'.\Illuminate\Support\Str::random(6);
    $tag = $href ? 'a' : 'span';
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif {{ $attributes->class(['logo', 'logo--lg' => $size === 'lg']) }} @if(! $text) aria-label="CIVIX KSA" @endif>
    <svg class="logo__mark" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="{{ $gid }}" x1="4" y1="4" x2="44" y2="44" gradientUnits="userSpaceOnUse">
                <stop offset="0" stop-color="#00C8F0"/>
                <stop offset="1" stop-color="#00A9FF"/>
            </linearGradient>
        </defs>
        <g stroke="url(#{{ $gid }})" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 15V9a4 4 0 0 1 4-4h6"/>
            <path d="M33 5h6a4 4 0 0 1 4 4v6"/>
            <path d="M43 33v6a4 4 0 0 1-4 4h-6"/>
            <path d="M15 43H9a4 4 0 0 1-4-4v-6"/>
        </g>
        <path d="M29.5 17.6a8.5 8.5 0 1 0 0 12.8" stroke="#F4F8FF" stroke-width="3.5" stroke-linecap="round"/>
        <circle cx="31" cy="24" r="2.2" fill="#00C8F0"/>
    </svg>
    @if($text)
        <span class="logo__text" lang="en" dir="ltr">CIVIX <span>KSA</span></span>
    @endif
</{{ $tag }}>
