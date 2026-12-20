@props(['items'])
{{-- Breadcrumb data for search engines: label => address, home is added first. --}}
<script type="application/ld+json">
{"@@context":"https://schema.org","@@type":"BreadcrumbList","itemListElement":[{"@@type":"ListItem","position":1,"name":{!! Js::encode(__('ui.nav_home')) !!},"item":{!! Js::encode(route('home')) !!}}
@foreach ($items as $label => $url),{"@@type":"ListItem","position":{{ $loop->iteration + 1 }},"name":{!! Js::encode($label) !!},"item":{!! Js::encode($url) !!}}
@endforeach
]}
</script>
