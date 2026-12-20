@extends('layouts.app')

@section('title', $caseFile->case_code)
@section('robots', 'noindex')

@section('content')
    <section class="relative isolate overflow-hidden bg-navy text-white">
        <div class="hero-photos" aria-hidden="true"><x-site.photo :scene="$caseFile->program?->country?->flag ?? 'us'" class="is-on" /></div>
        <div class="gg-container-narrow flex flex-wrap items-start justify-between gap-4 pb-32 pt-12 sm:pt-16">
            <div>
                <p class="text-slate-200" dir="auto">{{ $caseFile->program?->name ?? __('site.general_enquiry') }}</p>
                <h1 class="num mt-1 text-3xl font-extrabold tracking-tight sm:text-5xl" dir="ltr">{{ $caseFile->case_code }}</h1>
            </div>
            <form method="POST" action="{{ route('tracker.logout') }}">
                @csrf
                <button class="btn-ghost-light">{{ __('ui.tracker_sign_out') }}</button>
            </form>
        </div>
        @if ($stages->count() > 1)
            <div class="gg-container-narrow -mt-20 hidden pb-40 lg:block">
                <x-site.route-stages :names="$stages->pluck('name')" :at="(int) $stages->search(fn ($stage) => $stage->id === $caseFile->stage_id)" />
            </div>
        @endif
    </section>

    <div class="gg-container-narrow relative -mt-20 pb-16 sm:pb-24">
        <div class="rounded-2xl bg-white shadow-e3">
            <div class="p-7 sm:p-10">
                <p class="text-sm text-muted">{{ __('ui.tracker_current') }}</p>
                <p class="mt-1 flex items-center gap-3 font-display text-2xl font-extrabold text-navy sm:text-3xl" dir="auto">{{ $caseFile->stage?->name ?? __('site.not_set') }}</p>
                @if ($caseFile->stage?->client_message)<p class="mt-3 leading-relaxed text-muted" dir="auto">{{ $caseFile->stage->client_message }}</p>@endif
            </div>
            <div class="border-t-2 border-dashed border-line p-7 sm:p-10">
                <h2 class="font-display text-xl font-bold text-navy">{{ __('ui.tracker_timeline') }}</h2>
                <ol class="stages mt-6">
                    @forelse ($caseFile->updates as $update)
                        <li data-state="{{ $update->stage_id === $caseFile->stage_id ? 'now' : 'done' }}" class="pb-7">
                            <span class="stages-dot">@if ($update->stage_id !== $caseFile->stage_id)<x-icon name="check" class="h-4 w-4" stroke="3" />@endif</span>
                            <div dir="auto">
                                <p class="font-semibold">{{ $update->stage?->name ?? 'Update' }}</p>
                                <p class="mt-1 text-sm leading-relaxed text-muted">{{ $update->message }}</p>
                                <p class="num mt-1 text-sm text-muted">{{ $update->created_at?->timezone('Asia/Karachi')->format('j M Y, H:i') }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="text-muted">{{ __('site.tracker_empty') }}</li>
                    @endforelse
                </ol>
            </div>
        </div>
        <p class="mt-6 text-sm leading-relaxed text-muted">{{ __('ui.footer_disclaimer') }}</p>
    </div>
@endsection
