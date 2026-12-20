<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in — Global Gates Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { navy: '#0B1F4B', royal: '#1D4ED8' } } } };</script>
</head>
<body class="grid h-full place-items-center bg-navy">
    <div class="w-full max-w-sm rounded-2xl bg-white p-8 shadow-xl">
        <div class="mb-6 flex items-center gap-2">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-navy text-sm font-extrabold text-white">GG</span>
            <div>
                <p class="font-bold text-navy">Global Gates</p>
                <p class="text-xs text-slate-500">Admin panel</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-600">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-royal focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-600">Password</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-royal focus:outline-none">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300">
                Remember me
            </label>
            <button class="w-full rounded-lg bg-royal py-2.5 text-sm font-semibold text-white transition hover:bg-navy">
                Sign in
            </button>
        </form>
    </div>
</body>
</html>
