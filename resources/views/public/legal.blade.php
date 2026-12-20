@extends('layouts.app')

@php
    $title = match ($section) {
        'terms' => 'Terms of Service',
        'disclaimer' => 'Disclaimer',
        default => 'Privacy Policy',
    };
    $intro = match ($section) {
        'terms' => 'The terms that govern your use of this website and our consultancy services.',
        'disclaimer' => 'Important information about the limits of our service and visa outcomes.',
        default => 'How we collect, use and protect the information you share with us.',
    };
@endphp

@section('title', $title)

@section('content')
    {{-- ========================== HEADER BAND ========================== --}}
    <section class="gg-cover text-white">
        <div class="gg-container-narrow py-12 sm:py-16">
            <p class="eyebrow-light">Legal</p>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $title }}</h1>
            <p class="mt-4 text-body-lg text-slate-200">{{ $intro }}</p>
        </div>
    </section>

    <section class="gg-container-narrow py-10 sm:py-14">
        <x-ui.breadcrumb
            class="[&_a]:text-royal [&_a:hover]:text-navy"
            :items="[
                ['label' => __('ui.nav_home'), 'url' => route('home')],
                ['label' => $title],
            ]" />

        <article class="card mt-6 p-6 sm:p-9">
            <div class="prose-gg">
                @if ($section === 'disclaimer')
                    <p>Global Gates is a consultancy and is not a government body. Visa decisions are made solely by the relevant immigration authorities and no outcome is guaranteed.</p>
                    <p>The information on this website is provided for general guidance only and does not constitute legal advice.</p>
                @elseif ($section === 'terms')
                    <p>By using this website you agree to provide accurate information and to use our services lawfully.</p>
                    <p>We may update these terms from time to time. Continued use of the website constitutes acceptance of the updated terms.</p>
                @else
                    <p>We collect the details you submit so that we can respond to your enquiry and provide our services.</p>
                    <p>We do not sell your personal information. You may request access to or deletion of your data at any time.</p>
                @endif
                <p class="text-xs text-slate-400">Placeholder legal text. Please review with a qualified professional before launch.</p>
            </div>
        </article>
    </section>
@endsection
