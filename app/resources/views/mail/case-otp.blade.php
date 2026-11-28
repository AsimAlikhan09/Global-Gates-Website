<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Inter, Arial, sans-serif; color: #0F172A;">
    <h1 style="color: #0B1F4B;">Your case tracker code</h1>
    <p>Hi {{ $caseFile->lead->name }},</p>
    <p>Use the code below to view case <strong>{{ $caseFile->case_code }}</strong>:</p>
    <p style="font-size: 28px; font-weight: 800; letter-spacing: 4px; color: #1D4ED8;">{{ $code }}</p>
    <p>This code expires in 5 minutes. If you did not request it, you can ignore this email.</p>
</body>
</html>
