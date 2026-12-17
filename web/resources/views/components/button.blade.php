{{--
    Button. Renders <a> when "href" is given, otherwise <button>.
    Usage: <x-button>نص</x-button>
           <x-button variant="secondary" href="/track">تتبع</x-button>
           <x-button variant="danger" size="sm" type="submit">حذف</x-button>
    variant: primary | secondary | danger     size: sm | md | lg
--}}
@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'type' => 'button', 'block' => false])

@php
    $variant = in_array($variant, ['primary', 'secondary', 'danger'], true) ? $variant : 'primary';
    $classes = ['btn', 'btn--'.$variant, 'btn--'.$size => $size !== 'md', 'btn--block' => $block];
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
