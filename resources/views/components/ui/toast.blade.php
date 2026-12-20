@props(['variant' => 'plain'])

{{-- Lightweight, non-blocking toast host; Alpine controls visibility. --}}
<div x-data="{ show: false, message: '' }"
     @gg-toast.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 4000)"
     x-cloak
     x-show="show"
     x-transition.opacity
     class="fixed inset-x-4 bottom-24 z-[60] mx-auto max-w-sm sm:left-auto sm:right-6 sm:bottom-24 sm:mx-0"
     role="status" aria-live="polite">
    <div class="flex items-start gap-3 rounded-xl border border-line bg-white p-4 shadow-e3">
        <x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
        <p class="text-sm font-medium text-ink" x-text="message"></p>
        <button type="button" @click="show = false" class="ms-auto text-slate-400 hover:text-navy" aria-label="{{ __('ui.close') }}">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>
</div>
