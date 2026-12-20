@props(['title', 'lead' => null, 'scene' => 'us', 'back' => null, 'backLabel' => null])
{{-- Photo header of an admin page: title, one line of help, and the page's main action. --}}
<section class="admin-banner">
    <div class="hero-photos" aria-hidden="true"><x-site.photo :scene="$scene" class="is-on" /></div>
    <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-5">
        <div class="min-w-0">
            @if ($back)
                <a href="{{ $back }}" class="mb-3 inline-flex min-h-[32px] items-center gap-2 text-sm text-slate-200 hover:text-white"><x-icon name="arrow-left" class="h-4 w-4" />{{ $backLabel }}</a>
            @endif
            <h2 class="break-words text-2xl font-extrabold tracking-tight text-white sm:text-4xl">{{ $title }}</h2>
            @if ($lead)<p class="mt-2 max-w-xl text-slate-200">{{ $lead }}</p>@endif
        </div>
        {{ $slot }}
    </div>
    {{ $below ?? '' }}
</section>
