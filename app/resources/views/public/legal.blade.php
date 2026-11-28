@extends('layouts.app')

@php
    $catalog = [
        'privacy' => [
            'title' => 'Privacy Policy',
            'intro' => 'How we collect, use and protect the information you share with us.',
        ],
        'terms' => [
            'title' => 'Terms of Service',
            'intro' => 'The terms that govern your use of this website and our consultancy services.',
        ],
        'disclaimer' => [
            'title' => 'Disclaimer',
            'intro' => 'Important information about the limits of our service and visa outcomes.',
        ],
    ];
    $content = $catalog[$section] ?? $catalog['privacy'];
@endphp

@section('title', $content['title'])

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky">Legal</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold">{{ $content['title'] }}</h1>
            <p class="mt-4 text-slate-200">{{ $content['intro'] }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <article class="space-y-4 rounded-2xl border border-slate-200 bg-white p-8 text-sm leading-relaxed text-muted shadow-sm">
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
        </article>
    </section>
@endsection
