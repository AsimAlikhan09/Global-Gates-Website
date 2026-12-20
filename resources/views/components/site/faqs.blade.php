@props(['faqs'])
<div {{ $attributes->class(['divide-y divide-line border-y border-line']) }}>
    @foreach ($faqs as $faq)
        <details class="faq group">
            <summary class="flex min-h-[56px] cursor-pointer list-none items-center justify-between gap-4 py-4 font-display font-bold text-navy transition hover:text-royal [&::-webkit-details-marker]:hidden">
                <span dir="auto">{{ $faq->question }}</span>
                <x-icon name="chevron-down" class="h-5 w-5 shrink-0 text-royal transition duration-200 group-open:rotate-180" />
            </summary>
            <p dir="auto" class="max-w-2xl pb-5 leading-relaxed text-muted">{{ $faq->answer }}</p>
        </details>
    @endforeach
</div>
