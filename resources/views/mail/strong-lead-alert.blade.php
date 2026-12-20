<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Inter, Arial, sans-serif; color: #0F172A;">
    <h1 style="color: #0B1F4B;">New strong lead</h1>
    <p>A lead just scored in the <strong>Strong</strong> band on the eligibility check.</p>
    <ul>
        <li>Name: {{ $lead->name }}</li>
        <li>Phone: {{ $lead->phone }}</li>
        <li>Email: {{ $lead->email ?? '—' }}</li>
        <li>Program: {{ $lead->program?->name ?? '—' }}</li>
        <li>Score: {{ $lead->score }}</li>
    </ul>
    <p>Follow up quickly while the lead is warm.</p>
</body>
</html>
