@props(['name', 'title' => null, 'maxWidth' => 'max-w-lg'])

<div x-data="{ open: false }"
     x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
     x-on:keydown.escape.window="open = false"
     x-cloak>
    <div x-show="open" x-transition.opacity
         class="fixed inset-0 z-[70] bg-navy/60 backdrop-blur-sm" @click="open = false" aria-hidden="true"></div>

    <div x-show="open" x-transition
         class="fixed inset-0 z-[71] grid place-items-center p-4" role="dialog" aria-modal="true"
         aria-label="{{ $title ?? $name }}">
        <div class="w-full {{ $maxWidth }} rounded-2xl border border-line bg-white p-6 shadow-e3" @click.stop>
            <div class="flex items-start justify-between gap-4">
                @if ($title)
                    <h2 class="font-display text-lg font-extrabold text-navy">{{ $title }}</h2>
                @endif
                <button type="button" @click="open = false" class="ms-auto text-slate-400 hover:text-navy" aria-label="{{ __('ui.close') }}">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>
            <div class="mt-4">{{ $slot }}</div>
        </div>
    </div>
</div>
