@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => null,
    'hint' => null,
    'required' => false,
    'placeholder' => 'Select…',
])

@php
    $id = $attributes->get('id') ?? $name;
    $hasError = $errors->has($name);
    $selected = old($name, $value);
@endphp

<div>
    @if ($label)
        <label class="field-label" for="{{ $id }}">
            {{ $label }}@if ($required)<span class="text-rose-500"> *</span>@endif
        </label>
    @endif
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($required) required @endif
        {{ $attributes->except(['id'])->merge(['class' => 'field-input pe-10' . ($hasError ? ' field-input-invalid' : '')]) }}
    >
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $selected === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if ($hint && ! $hasError)<p class="field-hint">{{ $hint }}</p>@endif
    @error($name)<p class="field-error"><x-icon name="warning" class="h-3.5 w-3.5" />{{ $message }}</p>@enderror
</div>
