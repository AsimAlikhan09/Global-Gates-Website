@props(['items' => []])

@if (count($items))
    <nav aria-label="Breadcrumb" {{ $attributes }}>
        <ol class="flex flex-wrap items-center gap-2 text-xs font-medium text-slate-400">
            @foreach ($items as $item)
                <li class="flex items-center gap-2">
                    @if (! empty($item['url']) && ! $loop->last)
                        <a href="{{ $item['url'] }}" class="transition hover:text-navy">{{ $item['label'] }}</a>
                    @else
                        <span class="{{ $loop->last ? 'text-slate-600' : '' }}">{{ $item['label'] }}</span>
                    @endif
                    @unless ($loop->last)
                        <x-icon name="arrow-right" class="h-3 w-3 text-slate-300 rtl-flip" />
                    @endunless
                </li>
            @endforeach
        </ol>
    </nav>
@endif
