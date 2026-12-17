{{--
    Select with label, hint and validation error.
    Usage: <x-select name="city" label="المدينة" :options="['jeddah' => 'جدة', 'riyadh' => 'الرياض']" placeholder="اختر المدينة" />
    options: [value => label]. "selected" sets the default value.
--}}
@props(['name', 'label' => null, 'hint' => null, 'options' => [], 'placeholder' => null, 'selected' => null, 'id' => null])

@php
    $id ??= $name;
    $error = $errors->first($name);
    $current = (string) old($name, $selected);
@endphp

<div @class(['field', 'field--error' => $error])>
    @if($label)
        <label class="field__label" for="{{ $id }}">
            {{ $label }}
            @if($attributes->has('required'))<span class="field__required" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @if($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @elseif($hint) aria-describedby="{{ $id }}-hint" @endif
        {{ $attributes->class('select') }}
    >
        @if($placeholder)
            <option value="" @selected($current === '') disabled>{{ $placeholder }}</option>
        @endif
        @foreach($options as $value => $text)
            <option value="{{ $value }}" @selected($current === (string) $value)>{{ $text }}</option>
        @endforeach
        {{ $slot }}
    </select>

    @if($error)
        <span class="field__error" id="{{ $id }}-error">{{ $error }}</span>
    @elseif($hint)
        <span class="field__hint" id="{{ $id }}-hint">{{ $hint }}</span>
    @endif
</div>
