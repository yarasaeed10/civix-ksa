{{--
    Card container.
    Usage: <x-card title="عنوان">المحتوى</x-card>
           <x-card elevated>...</x-card>   <x-card interactive>...</x-card>
--}}
@props(['title' => null, 'elevated' => false, 'interactive' => false])

<div {{ $attributes->class(['card', 'card--elevated' => $elevated, 'card--interactive' => $interactive]) }}>
    @isset($icon)
        <div class="feature__icon" aria-hidden="true">{{ $icon }}</div>
    @endisset
    @if($title)
        <h3 class="card__title">{{ $title }}</h3>
    @endif
    {{ $slot }}
</div>
