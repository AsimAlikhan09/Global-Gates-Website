@props(['post', 'index' => 0])
<a href="{{ route('blog.show', $post->slug) }}" class="post-card reveal" style="transition-delay: {{ $index % 3 * 70 }}ms">
    <x-site.gate :scene="$post->scene()" :src="$post->cover" class="h-56 w-full" />
    <span class="flex flex-1 flex-col p-6" dir="auto">
        <span class="text-sm text-muted">{{ $post->published_at?->translatedFormat('j F Y') }}@if ($post->category)<span class="ms-3 font-semibold text-royal">{{ $post->category }}</span>@endif</span>
        <span class="mt-2 font-display text-xl font-extrabold leading-snug tracking-tight text-navy" role="heading" aria-level="3">{{ $post->title }}</span>
        <span class="mt-2 leading-relaxed text-muted">{{ $post->excerpt }}</span>
        <span class="link mt-auto pt-4 text-sm">{{ __('site.blog_read') }}<x-icon name="arrow-right" class="h-4 w-4 rtl-flip" /></span>
    </span>
</a>
