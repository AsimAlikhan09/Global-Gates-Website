@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'required' => false,
    'placeholder' => null,
])

@php
    $id = $attributes->get('id') ?? $name;
    $hasError = $errors->has($name);
@endphp

<div>
    @if ($label)
        <label class="field-label" for="{{ $id }}">
            {{ $label }}@if ($required)<span class="text-rose-500"> *</span>@endif
        </label>
    @endif
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($required) required @endif
        {{ $attributes->except(['id'])->merge(['class' => 'field-input' . ($hasError ? ' field-input-invalid' : '')]) }}
    >
    @if ($hint && ! $hasError)<p class="field-hint">{{ $hint }}</p>@endif
    @error($name)<p class="field-error"><x-icon name="warning" class="h-3.5 w-3.5" />{{ $message }}</p>@enderror
</div>
