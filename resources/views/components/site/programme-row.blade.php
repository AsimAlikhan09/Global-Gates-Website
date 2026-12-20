@props(['program', 'place' => null])
{{-- One flight on the board: details on the name, check on the button. --}}
<li class="board-row">
    <span class="flap-cell w-[5.5rem]" dir="ltr">{{ $program->code }}</span>
    <div class="min-w-0">
        <a href="{{ route('programs.show', $program->slug) }}" class="font-display text-base font-bold text-white underline-offset-4 hover:underline sm:text-lg" dir="auto">{{ $program->name }}</a>
        <p class="mt-0.5 text-sm text-slate-300" dir="auto">{{ $program->summary }}</p>
    </div>
    @if ($place)<span class="hidden text-sm text-slate-200 lg:block">{{ $place }}</span>@endif
    <a href="{{ route('eligibility.create', $program->slug) }}" class="btn btn-sm board-check" aria-label="{{ __('ui.cta_check') }}: {{ $program->name }}">
        {{ __('site.check') }}<x-icon name="arrow-right" class="h-4 w-4 rtl-flip" />
    </a>
</li>
