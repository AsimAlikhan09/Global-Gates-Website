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
    <x-site.page-hero :title="$title" :lead="$intro" scene="default" />

    <section class="gg-container-narrow py-12 sm:py-16">
        <article>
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
                <p class="text-xs text-muted">Placeholder legal text. Please review with a qualified professional before launch.</p>
            </div>
        </article>
    </section>
@endsection
