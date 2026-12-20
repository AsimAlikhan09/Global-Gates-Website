@props(['faqs'])
<script type="application/ld+json">
{"@@context":"https://schema.org","@@type":"FAQPage","mainEntity":[
@foreach ($faqs as $faq){"@@type":"Question","name":{!! Js::encode($faq->question) !!},"acceptedAnswer":{"@@type":"Answer","text":{!! Js::encode($faq->answer) !!}}}@unless ($loop->last),@endunless
@endforeach
]}
</script>
