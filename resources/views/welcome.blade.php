<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pulse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-6">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(16,185,129,0.18),transparent_28%),radial-gradient(circle_at_top_right,rgba(255,255,255,0.05),transparent_20%)]"></div>

        <div class="relative z-10 text-center">
            <div class="mb-6 text-5xl">🐦</div>

            <h1 class="text-7xl font-bold tracking-tight text-white sm:text-8xl">
                Pulse
            </h1>

            <p class="mt-6 text-lg text-zinc-400">
                Say what’s on your mind. Simply.
            </p>

            <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                <a href="{{ route('login') }}" class="pulse-button-secondary min-w-[160px]">
                    Log in
                </a>

                <a href="{{ route('register') }}" class="pulse-button min-w-[160px]">
                    Create account
                </a>
            </div>
        </div>
    </div>
</body>
</html>