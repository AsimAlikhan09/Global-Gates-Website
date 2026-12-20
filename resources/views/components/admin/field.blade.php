@props(['name', 'label', 'value' => null, 'type' => 'text', 'rows' => null, 'hint' => null, 'required' => false, 'wide' => false])
{{-- One labelled field of an admin form, with its own error line. --}}
<div @class(['sm:col-span-2' => $wide])>
    <label class="ctl-label" for="{{ $name }}">{{ $label }}@if ($required)<span class="text-rose-600" aria-hidden="true"> *</span>@endif</label>
    @if ($rows)
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required) {{ $attributes->class(['ctl', 'ctl-bad' => $errors->has($name)]) }}>{{ old($name, $value) }}</textarea>
    @elseif ($slot->isNotEmpty())
        <select id="{{ $name }}" name="{{ $name }}" @required($required) {{ $attributes->class(['ctl', 'ctl-bad' => $errors->has($name)]) }}>{{ $slot }}</select>
    @else
        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" @required($required) {{ $attributes->class(['ctl', 'ctl-bad' => $errors->has($name)]) }}>
    @endif
    @error($name)<p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>@else @if ($hint)<p class="mt-1.5 text-sm text-muted">{{ $hint }}</p>@endif @enderror
</div>
