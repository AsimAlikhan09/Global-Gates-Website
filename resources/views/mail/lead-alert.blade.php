<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Inter, Arial, sans-serif; color: #0F172A;">
    <h1 style="color: #0B1F4B;">New enquiry from {{ $lead->name }}</h1>
    <ul>
        <li>Service: {{ $lead->service?->name ?? 'Not chosen' }}</li>
        <li>Package: {{ $lead->package?->name ?? 'Not chosen' }}</li>
        <li>Programme: {{ $lead->program?->name ?? 'Not chosen' }}</li>
        <li>Phone: {{ $lead->phone }}</li>
        <li>Email: {{ $lead->email ?? 'Not given' }}</li>
        <li>Came from: {{ \App\Enums\LeadSource::LABELS[$lead->source] ?? $lead->source }}</li>
        @if ($lead->form_version)<li>Eligibility score: {{ $lead->score }} of 100</li>@endif
    </ul>
    @if ($lead->answers['message'] ?? null)<p style="white-space: pre-line;">{{ $lead->answers['message'] }}</p>@endif
    <p><a href="{{ route('admin.leads.show', $lead) }}">Open this lead</a></p>
</body>
</html>
