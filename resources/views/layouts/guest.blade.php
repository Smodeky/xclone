<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Pulse') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-6 py-12">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(16,185,129,0.18),transparent_28%),radial-gradient(circle_at_top_right,rgba(255,255,255,0.05),transparent_20%)]"></div>

        <div class="relative z-10 w-full max-w-md">
            <div class="mb-8 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="text-2xl">🐦</span>
                    <span class="text-4xl font-bold tracking-tight text-white">Pulse</span>
                </a>
            </div>

            <div class="pulse-card p-8">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>