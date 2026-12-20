@props(['name', 'label', 'on' => true])
<label class="flex min-h-[44px] cursor-pointer items-center gap-3 text-sm font-medium text-navy">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $on)) class="switch">
    {{ $label }}
</label>
