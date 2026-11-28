<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Inter, Arial, sans-serif; color: #0F172A;">
    <h1 style="color: #0B1F4B;">Consultation booked</h1>
    <p>Hi {{ $consultation->lead->name }},</p>
    <p>Your Global Gates consultation has been booked.</p>
    <ul>
        <li>When: {{ $consultation->slot_at->format('d M Y, H:i') }}</li>
        <li>Mode: {{ ucfirst($consultation->mode->value) }}</li>
    </ul>
    <p>Our team will confirm the slot and share the joining details shortly.</p>
    <p style="color: #475569; font-size: 12px;">
        Global Gates is a consultancy. Visa decisions are made solely by the immigration authorities.
    </p>
</body>
</html>
