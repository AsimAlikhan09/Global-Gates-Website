@props(['path', 'changed' => null])
@php
    $root = request()->attributes->get('site_root', rtrim(config('app.url'), '/'));
    $en = $root.$path;
    $ur = rtrim($root.'/ur'.$path, '/');
@endphp
@foreach ([$en, $ur] as $address)
<url><loc>{{ $address }}</loc>@if ($changed)<lastmod>{{ $changed->toAtomString() }}</lastmod>@endif<xhtml:link rel="alternate" hreflang="en" href="{{ $en }}"/><xhtml:link rel="alternate" hreflang="ur" href="{{ $ur }}"/><xhtml:link rel="alternate" hreflang="x-default" href="{{ $en }}"/></url>
@endforeach
