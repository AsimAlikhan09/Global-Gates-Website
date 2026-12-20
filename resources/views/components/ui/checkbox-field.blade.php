@props(['name', 'label', 'checked' => false, 'required' => false, 'value' => '1'])

@php $id = $attributes->get('id') ?? $name; @endphp

<label class="flex min-h-[44px] cursor-pointer items-start gap-3 text-sm text-muted" for="{{ $id }}">
    <input id="{{ $id }}" type="checkbox" name="{{ $name }}" value="{{ $value }}"
           @if ($required) required @endif @checked(old($name, $checked))
           {{ $attributes->except(['id'])->merge(['class' => 'mt-0.5 h-5 w-5 rounded border-line text-royal focus:ring-royal/30']) }}>
    <span>{{ $label }}</span>
</label>
@error($name)<p class="field-error ms-8"><x-icon name="warning" class="h-3.5 w-3.5" />{{ $message }}</p>@enderror
