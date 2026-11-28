@props(['lines' => 3, 'class' => ''])

<div {{ $attributes->merge(['class' => 'space-y-3 ' . $class]) }} aria-hidden="true">
    @for ($i = 0; $i < $lines; $i++)
        <div class="skeleton h-4" style="width: {{ 100 - ($i % 3) * 14 }}%"></div>
    @endfor
</div>
