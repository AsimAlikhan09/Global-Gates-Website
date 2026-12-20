@props(['name', 'label', 'current' => null, 'hint' => null])
{{-- File field with a preview of the chosen or stored picture. --}}
<div x-data="{ shown: @js($current ? asset(\App\Services\ImageService::small($current)) : ''), gone: false }">
    <label class="ctl-label" for="{{ $name }}">{{ $label }}</label>
    <img x-show="shown && ! gone" x-cloak :src="shown || null" alt="" class="mb-3 h-40 w-full rounded-xl bg-ice object-cover">
    <input type="file" id="{{ $name }}" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" class="ctl !h-auto py-2"
           @change="if ($el.files[0]) { shown = URL.createObjectURL($el.files[0]); gone = false }">
    @if ($current)
        <label class="mt-2 flex min-h-[36px] items-center gap-2 text-sm text-muted"><input type="checkbox" name="remove_{{ $name }}" value="1" x-model="gone" class="rounded border-slate-300">Remove this picture</label>
    @endif
    @error($name)<p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>@else @if ($hint)<p class="mt-1.5 text-sm text-muted">{{ $hint }}</p>@endif @enderror
</div>
