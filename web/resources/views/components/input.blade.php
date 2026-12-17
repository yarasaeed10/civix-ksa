{{--
    Text input with label, hint and validation error.
    Usage: <x-input name="tracking_code" label="رقم البلاغ" placeholder="CVX-1234" required />
    Any extra attribute (type, value, inputmode...) is passed to the <input>.
--}}
@props(['name', 'label' => null, 'hint' => null, 'type' => 'text', 'id' => null])

@php
    $id ??= $name;
    $error = $errors->first($name);
@endphp

<div @class(['field', 'field--error' => $error])>
    @if($label)
        <label class="field__label" for="{{ $id }}">
            {{ $label }}
            @if($attributes->has('required'))<span class="field__required" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        id="{{ $id }}"
        name="{{ $name }}"
        @if($type !== 'password' && $type !== 'file') value="{{ old($name, $attributes->get('value')) }}" @endif
        @if($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @elseif($hint) aria-describedby="{{ $id }}-hint" @endif
        {{ $attributes->except('value')->class('input') }}
    >

    @if($error)
        <span class="field__error" id="{{ $id }}-error">{{ $error }}</span>
    @elseif($hint)
        <span class="field__hint" id="{{ $id }}-hint">{{ $hint }}</span>
    @endif
</div>
